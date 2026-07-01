<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    case 'GET':
        if ($id) {
            getProperty($id);
        } elseif ($action === 'featured') {
            getFeaturedProperties();
        } else {
            getProperties();
        }
        break;
    case 'POST':
        createProperty(json_decode(file_get_contents('php://input'), true));
        break;
    case 'PUT':
        updateProperty($id, json_decode(file_get_contents('php://input'), true));
        break;
    case 'DELETE':
        deleteProperty($id);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}


function buildProperty($row, $db) {
    $pid = (int)$row['property_id'];

    $imgStmt = $db->prepare(
        "SELECT image_url, is_primary FROM property_images
         WHERE property_id = ? ORDER BY display_order ASC"
    );
    $imgStmt->bind_param('i', $pid);
    $imgStmt->execute();
    $imgResult = $imgStmt->get_result();
    $images = [];
    while ($img = $imgResult->fetch_assoc()) {
        $images[] = $img['image_url'];
    }
    $imgStmt->close();

    $amenStmt = $db->prepare(
        "SELECT a.name FROM amenities a
         JOIN property_amenities pa ON a.amenity_id = pa.amenity_id
         WHERE pa.property_id = ?"
    );
    $amenStmt->bind_param('i', $pid);
    $amenStmt->execute();
    $amenResult = $amenStmt->get_result();
    $amenities = [];
    while ($am = $amenResult->fetch_assoc()) {
        $amenities[] = $am['name'];
    }
    $amenStmt->close();

    return [
        'id'          => $pid,
        'title'       => $row['title'],
        'description' => $row['description'],
        'price'       => (float)$row['price'],
        'bedrooms'    => (int)$row['bedrooms'],
        'bathrooms'   => (int)$row['bathrooms'],
        'area'        => (int)$row['area_sqft'],
        'address'     => $row['address'],
        'city'        => $row['city'],
        'state'       => $row['state'],
        'zipCode'     => $row['zip_code'],
        'type'        => $row['type_name'],
        'listingType' => $row['listing_type'],
        'status'      => $row['status'],
        'featured'    => (bool)$row['featured'],
        'yearBuilt'   => (int)$row['year_built'],
        'createdAt'   => $row['created_at'],
        'images'      => count($images) ? $images : ['images/properties/placeholder.jpg'],
        'amenities'   => $amenities,
        'agentId'     => (int)$row['agent_id'],
        'agent'       => [
            'id'       => (int)$row['agent_id'],
            'name'     => $row['agent_first'] . ' ' . $row['agent_last'],
            'email'    => $row['agent_email'],
            'phone'    => $row['agent_phone'],
            'photoUrl' => $row['agent_photo'] ?? 'images/agents/placeholder.jpg',
            'rating'   => (float)$row['agent_rating'],
            'reviewCount' => (int)$row['agent_sales']
        ]
    ];
}

//  Get all properties (with optional filters)
function getProperties() {
    $db = getDB();

    $where  = ['p.status != "inactive"'];
    $params = [];
    $types  = '';

    // Filter: city / location
    if (!empty($_GET['city'])) {
        $where[]  = 'p.city LIKE ?';
        $params[] = '%' . $_GET['city'] . '%';
        $types   .= 's';
    }

    // Filter: property type
    if (!empty($_GET['type'])) {
        $where[]  = 'pt.type_name LIKE ?';
        $params[] = '%' . $_GET['type'] . '%';
        $types   .= 's';
    }

    // Filter: listing type (sale / rent)
    if (!empty($_GET['listing_type'])) {
        $where[]  = 'p.listing_type = ?';
        $params[] = $_GET['listing_type'];
        $types   .= 's';
    }

    // Filter: price range
    if (!empty($_GET['min_price'])) {
        $where[]  = 'p.price >= ?';
        $params[] = (float)$_GET['min_price'];
        $types   .= 'd';
    }
    if (!empty($_GET['max_price'])) {
        $where[]  = 'p.price <= ?';
        $params[] = (float)$_GET['max_price'];
        $types   .= 'd';
    }

    // Filter: bedrooms
    if (!empty($_GET['bedrooms'])) {
        $beds = (int)$_GET['bedrooms'];
        if ($beds >= 4) {
            $where[]  = 'p.bedrooms >= ?';
            $params[] = $beds;
        } else {
            $where[]  = 'p.bedrooms = ?';
            $params[] = $beds;
        }
        $types .= 'i';
    }

    // Sort
    $sortMap = [
        'newest'     => 'p.created_at DESC',
        'oldest'     => 'p.created_at ASC',
        'price-low'  => 'p.price ASC',
        'price-high' => 'p.price DESC',
    ];
    $sort = $sortMap[$_GET['sort'] ?? 'newest'] ?? 'p.created_at DESC';

    $whereSQL = implode(' AND ', $where);

    $sql = "SELECT p.*, pt.type_name,
                   u.first_name AS agent_first, u.last_name AS agent_last,
                   u.email AS agent_email,
                   a.phone AS agent_phone, a.photo_url AS agent_photo,
                   a.rating AS agent_rating, a.total_sales AS agent_sales
            FROM properties p
            JOIN property_types pt ON p.type_id = pt.type_id
            JOIN agents a          ON p.agent_id = a.agent_id
            JOIN users u           ON a.user_id  = u.user_id
            WHERE $whereSQL
            ORDER BY $sort";

    $stmt = $db->prepare($sql);

    if ($types && count($params)) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();

    $properties = [];
    while ($row = $result->fetch_assoc()) {
        $properties[] = buildProperty($row, $db);
    }

    $stmt->close();
    $db->close();

    echo json_encode($properties);
}

//  Get featured properties
function getFeaturedProperties() {
    $db = getDB();

    $sql = "SELECT p.*, pt.type_name,
                   u.first_name AS agent_first, u.last_name AS agent_last,
                   u.email AS agent_email,
                   a.phone AS agent_phone, a.photo_url AS agent_photo,
                   a.rating AS agent_rating, a.total_sales AS agent_sales
            FROM properties p
            JOIN property_types pt ON p.type_id = pt.type_id
            JOIN agents a          ON p.agent_id = a.agent_id
            JOIN users u           ON a.user_id  = u.user_id
            WHERE p.featured = TRUE AND p.status != 'inactive'
            ORDER BY p.created_at DESC
            LIMIT 6";

    $result = $db->query($sql);
    $properties = [];
    while ($row = $result->fetch_assoc()) {
        $properties[] = buildProperty($row, $db);
    }

    $db->close();
    echo json_encode($properties);
}

//  Get a single property
function getProperty($id) {
    $db = getDB();

    $stmt = $db->prepare(
        "SELECT p.*, pt.type_name,
                u.first_name AS agent_first, u.last_name AS agent_last,
                u.email AS agent_email,
                a.phone AS agent_phone, a.photo_url AS agent_photo,
                a.rating AS agent_rating, a.total_sales AS agent_sales
         FROM properties p
         JOIN property_types pt ON p.type_id = pt.type_id
         JOIN agents a          ON p.agent_id = a.agent_id
         JOIN users u           ON a.user_id  = u.user_id
         WHERE p.property_id = ?"
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row    = $result->fetch_assoc();
    $stmt->close();

    if (!$row) {
        http_response_code(404);
        echo json_encode(['error' => 'Property not found']);
        $db->close();
        return;
    }

    echo json_encode(buildProperty($row, $db));
    $db->close();
}

//  Create property 

function createProperty($data) {
    $db = getDB();

    if (!isset($data['typeId']) && isset($data['type'])) {
        $typeMap = [
            'house'      => 1,
            'apartment'  => 2,
            'condo'      => 3,
            'townhouse'  => 4,
            'land'       => 5,
            'commercial' => 6
        ];
        $incomingType = strtolower(trim($data['type']));
        if (isset($typeMap[$incomingType])) {
            $data['typeId'] = $typeMap[$incomingType];
        }
    }

    if (!isset($data['agentId']) && isset($data['agent_id'])) {
        $data['agentId'] = $data['agent_id'];
    }

    $required = ['title', 'price', 'address', 'city', 'state', 'agentId', 'typeId'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Field '$field' is required. Missing: $field"]);
            return;
        }
    }

    $stmt = $db->prepare(
        "INSERT INTO properties
         (agent_id, type_id, title, description, price, bedrooms, bathrooms,
          area_sqft, address, city, state, zip_code, status, listing_type, featured, year_built)
         VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"
    );

    if (!$stmt) {
        http_response_code(500);
        echo json_encode(['error' => 'Database prepare failed: ' . $db->error]);
        return;
    }

    $agentId     = (int)$data['agentId'];
    $typeId      = (int)$data['typeId'];
    $title       = $data['title'];
    $description = $data['description'] ?? '';
    $price       = (float)$data['price'];
    $bedrooms    = (int)($data['bedrooms'] ?? 0);
    $bathrooms   = (int)($data['bathrooms'] ?? 0);
    $area        = (int)($data['area'] ?? 0);
    $address     = $data['address'];
    $city        = $data['city'];
    $state       = $data['state'];
    $zip         = $data['zipCode'] ?? '';
    $status      = $data['status'] ?? 'active';
    $listingType = $data['listingType'] ?? 'sale';
    $featured    = (int)($data['featured'] ?? 0);
    $yearBuilt   = (int)($data['yearBuilt'] ?? date('Y'));

    $stmt->bind_param(
        'iissdiiissssssii',
        $agentId, $typeId, $title, $description, $price,
        $bedrooms, $bathrooms, $area,
        $address, $city, $state, $zip,
        $status, $listingType, $featured, $yearBuilt
    );

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to execute query: ' . $stmt->error]);
        $stmt->close();
        $db->close();
        return;
    }

    $newId = $db->insert_id;

    if (!empty($data['amenities']) && is_array($data['amenities'])) {
        foreach ($data['amenities'] as $amenityName) {
            $aStmt = $db->prepare("SELECT amenity_id FROM amenities WHERE name = ?");
            $aStmt->bind_param('s', $amenityName);
            $aStmt->execute();
            $aResult = $aStmt->get_result();
            $amenity = $aResult->fetch_assoc();
            $aStmt->close();

            if ($amenity) {
                $paStmt = $db->prepare(
                    "INSERT IGNORE INTO property_amenities (property_id, amenity_id) VALUES (?,?)"
                );
                $paStmt->bind_param('ii', $newId, $amenity['amenity_id']);
                $paStmt->execute();
                $paStmt->close();
            }
        }
    }

    $stmt->close();
    $db->close();

    http_response_code(201);
    echo json_encode(['success' => true, 'id' => $newId]);
}

// Update property
function updateProperty($id, $data) {
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Property ID required']);
        return;
    }

    $db = getDB();

    $stmt = $db->prepare(
        "UPDATE properties SET
            title        = ?, description = ?, price     = ?,
            bedrooms     = ?, bathrooms   = ?, area_sqft = ?,
            address      = ?, city        = ?, state     = ?,
            zip_code     = ?, status      = ?, listing_type = ?,
            featured     = ?, year_built  = ?
         WHERE property_id = ?"
    );

    $title       = $data['title']       ?? '';
    $description = $data['description'] ?? '';
    $price       = (float)($data['price']     ?? 0);
    $bedrooms    = (int)($data['bedrooms']    ?? 0);
    $bathrooms   = (int)($data['bathrooms']   ?? 0);
    $area        = (int)($data['area']        ?? 0);
    $address     = $data['address']     ?? '';
    $city        = $data['city']        ?? '';
    $state       = $data['state']       ?? '';
    $zip         = $data['zipCode']     ?? '';
    $status      = $data['status']      ?? 'active';
    $listingType = $data['listingType'] ?? 'sale';
    $featured    = (int)($data['featured']    ?? 0);
    $yearBuilt   = (int)($data['yearBuilt']   ?? date('Y'));

    $stmt->bind_param(
        'ssdiiissssssiiii',
        $title, $description, $price,
        $bedrooms, $bathrooms, $area,
        $address, $city, $state, $zip,
        $status, $listingType, $featured, $yearBuilt,
        $id
    );

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update property']);
        $stmt->close();
        $db->close();
        return;
    }

    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
}

// Delete property

function deleteProperty($id) {
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Property ID required']);
        return;
    }

    $db   = getDB();
    $stmt = $db->prepare("DELETE FROM properties WHERE property_id = ?");
    $stmt->bind_param('i', $id);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete property']);
        $stmt->close();
        $db->close();
        return;
    }

    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
}
?>