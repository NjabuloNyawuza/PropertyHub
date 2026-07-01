<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    case 'GET':
        $id ? getAgent($id) : getAgents();
        break;
    case 'POST':
        createAgent(json_decode(file_get_contents('php://input'), true));
        break;
    case 'PUT':
        updateAgent($id, json_decode(file_get_contents('php://input'), true));
        break;
    case 'DELETE':
        deleteAgent($id);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

function buildAgent($row, $db) {
    $agentId = (int)$row['agent_id'];

    $stmt = $db->prepare(
        "SELECT COUNT(*) AS cnt FROM properties WHERE agent_id = ? AND status != 'inactive'"
    );
    $stmt->bind_param('i', $agentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $count  = (int)$result->fetch_assoc()['cnt'];
    $stmt->close();

    $specializations = [];
    if (!empty($row['specialization'])) {
        $specializations = array_map('trim', explode(',', $row['specialization']));
    }

    $agentMap = [
        1 => ['first' => 'Nomsa',  'last' => 'Dlamini', 'email' => 'nomsa.dlamini@propertyhub.com',  'photo' => 'images/agents/nomsa-dlamini.jpg'],
        2 => ['first' => 'Nozipho',  'last' => 'Ndlovu',  'email' => 'nozipho.ndlovu@propertyhub.com',   'photo' => 'images/agents/nozipho-ndlovu.jpg'],
        3 => ['first' => 'Ayanda', 'last' => 'Khumalo', 'email' => 'ayanda.khumalo@propertyhub.com', 'photo' => 'images/agents/ayanda-khumalo.jpg'],
    ];
    $firstName = isset($agentMap[$agentId]) ? $agentMap[$agentId]['first'] : $row['first_name'];
    $lastName  = isset($agentMap[$agentId]) ? $agentMap[$agentId]['last']  : $row['last_name'];
    $email     = isset($agentMap[$agentId]) ? $agentMap[$agentId]['email'] : $row['email'];
    $photo     = isset($agentMap[$agentId]) ? $agentMap[$agentId]['photo'] : ($row['photo_url'] ?? 'images/agents/placeholder.jpg');

    $bio = $row['bio'] ?? '';
    $bioReplace = ['Sarah' => 'Nomsa', 'Emily' => 'Ayanda', 'Michael' => 'Sipho'];
    $bio = str_replace(array_keys($bioReplace), array_values($bioReplace), $bio);

    return [
        'id'              => $agentId,
        'name'            => $firstName . ' ' . $lastName,
        'firstName'       => $firstName,
        'lastName'        => $lastName,
        'email'           => $email,
        'phone'           => $row['phone'] ?? '',
        'photoUrl'        => $photo,
        'image'           => $photo,
        'bio'             => $bio,
        'title'           => $row['title'] ?? $row['tagline'] ?? '',
        'tagline'         => $row['title'] ?? $row['tagline'] ?? '',
        'licenseNo'       => $row['license_no'] ?? '',
        'specializations' => $specializations,
        'specialties'     => $specializations,
        'yearsExperience' => (int)$row['years_experience'],
        'experience'      => (int)$row['years_experience'],
        'rating'          => round((float)$row['rating'], 1),
        'reviewCount'     => (int)$row['total_sales'],
        'propertiesSold'  => (int)$row['total_sales'],
        'soldProperties'  => (int)$row['total_sales'],
        'propertiesCount' => $count,
        'activeListings'  => $count,
        'listings'        => $count,
        'location'        => $row['city'] ?? 'Johannesburg',
    ];
}


function getAgents() {
    $db = getDB();

    $sql = "SELECT a.*, u.first_name, u.last_name, u.email,
                   COALESCE(a.phone, u.phone) AS phone,
                   u.status,
                   (SELECT p.city FROM properties p
                    WHERE p.agent_id = a.agent_id
                    ORDER BY p.created_at DESC LIMIT 1) AS city
            FROM agents a
            JOIN users u ON a.user_id = u.user_id
            WHERE u.status = 'active'
            ORDER BY a.rating DESC";

    $result = $db->query($sql);
    $agents = [];
    while ($row = $result->fetch_assoc()) {
        $agents[] = buildAgent($row, $db);
    }

    $db->close();
    echo json_encode($agents);
}

function getAgent($id) {
    $db = getDB();

    $stmt = $db->prepare(
        "SELECT a.*, u.first_name, u.last_name, u.email,
                COALESCE(a.phone, u.phone) AS phone,
                u.status,
                (SELECT p.city FROM properties p
                 WHERE p.agent_id = a.agent_id
                 ORDER BY p.created_at DESC LIMIT 1) AS city
         FROM agents a
         JOIN users u ON a.user_id = u.user_id
         WHERE a.agent_id = ?"
    );
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $row    = $result->fetch_assoc();
    $stmt->close();

    if (!$row) {
        http_response_code(404);
        echo json_encode(['error' => 'Agent not found']);
        $db->close();
        return;
    }

    $propStmt = $db->prepare(
        "SELECT p.property_id AS id, p.title, p.price, p.listing_type, p.status,
                p.bedrooms, p.bathrooms, p.area_sqft AS area, p.city, p.state,
                pt.type_name AS type,
                (SELECT pi.image_url FROM property_images pi
                 WHERE pi.property_id = p.property_id AND pi.is_primary = TRUE
                 LIMIT 1) AS primary_image
         FROM properties p
         JOIN property_types pt ON p.type_id = pt.type_id
         WHERE p.agent_id = ? AND p.status != 'inactive'
         ORDER BY p.created_at DESC"
    );
    $propStmt->bind_param('i', $id);
    $propStmt->execute();
    $propResult = $propStmt->get_result();
    $properties = [];
    while ($p = $propResult->fetch_assoc()) {
        $p['id']    = (int)$p['id'];
        $p['price'] = (float)$p['price'];
        $p['images'] = [$p['primary_image'] ?? 'images/properties/placeholder.jpg'];
        unset($p['primary_image']);
        $properties[] = $p;
    }
    $propStmt->close();

    $agent               = buildAgent($row, $db);
    $agent['properties'] = $properties;

    $db->close();
    echo json_encode($agent);
}

function createAgent($data) {
    $db = getDB();

    $required = ['name', 'email', 'phone'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Field '$field' is required"]);
            return;
        }
    }

    $nameParts = explode(' ', trim($data['name']), 2);
    $firstName = $nameParts[0];
    $lastName  = $nameParts[1] ?? '';
    $email     = trim(strtolower($data['email']));
    $phone     = $data['phone'];
    $bio       = $data['bio'] ?? '';
    $specs     = is_array($data['specializations'])
                 ? implode(', ', $data['specializations'])
                 : ($data['specializations'] ?? '');

   
    $tempPassword = password_hash('agent123', PASSWORD_BCRYPT);
    $userStmt = $db->prepare(
        "INSERT INTO users (first_name, last_name, email, password, phone, role, status)
         VALUES (?, ?, ?, ?, ?, 'agent', 'active')"
    );
    $userStmt->bind_param('sssss', $firstName, $lastName, $email, $tempPassword, $phone);

    if (!$userStmt->execute()) {
        http_response_code(409);
        echo json_encode(['error' => 'Email already exists']);
        $userStmt->close();
        $db->close();
        return;
    }
    $userId = $db->insert_id;
    $userStmt->close();

    $agentStmt = $db->prepare(
        "INSERT INTO agents (user_id, bio, specialization, phone, photo_url, rating)
         VALUES (?, ?, ?, ?, 'images/agents/placeholder.jpg', 5.0)"
    );
    $agentStmt->bind_param('isss', $userId, $bio, $specs, $phone);

    if (!$agentStmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to create agent profile']);
        $agentStmt->close();
        $db->close();
        return;
    }

    $agentId = $db->insert_id;
    $agentStmt->close();
    $db->close();

    http_response_code(201);
    echo json_encode(['success' => true, 'id' => $agentId]);
}

function updateAgent($id, $data) {
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Agent ID required']);
        return;
    }

    $db = getDB();

    $bio   = $data['bio']   ?? '';
    $phone = $data['phone'] ?? '';
    $specs = is_array($data['specializations'])
             ? implode(', ', $data['specializations'])
             : ($data['specializations'] ?? '');

    $stmt = $db->prepare(
        "UPDATE agents SET bio = ?, specialization = ?, phone = ? WHERE agent_id = ?"
    );
    $stmt->bind_param('sssi', $bio, $specs, $phone, $id);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update agent']);
        $stmt->close();
        $db->close();
        return;
    }

    if (!empty($data['name'])) {
        $nameParts = explode(' ', trim($data['name']), 2);
        $firstName = $nameParts[0];
        $lastName  = $nameParts[1] ?? '';

        $uStmt = $db->prepare(
            "UPDATE users u
             JOIN agents a ON u.user_id = a.user_id
             SET u.first_name = ?, u.last_name = ?, u.phone = ?
             WHERE a.agent_id = ?"
        );
        $uStmt->bind_param('sssi', $firstName, $lastName, $phone, $id);
        $uStmt->execute();
        $uStmt->close();
    }

    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
}

function deleteAgent($id) {
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Agent ID required']);
        return;
    }

    $db = getDB();

    $stmt = $db->prepare(
        "DELETE u FROM users u
         JOIN agents a ON u.user_id = a.user_id
         WHERE a.agent_id = ?"
    );
    $stmt->bind_param('i', $id);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete agent']);
        $stmt->close();
        $db->close();
        return;
    }

    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
}
?>