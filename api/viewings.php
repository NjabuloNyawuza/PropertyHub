<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;

switch ($method) {
    case 'GET':
        getViewings();
        break;
    case 'POST':
        createViewing(json_decode(file_get_contents('php://input'), true));
        break;
    case 'PUT':
        updateViewing($id, json_decode(file_get_contents('php://input'), true));
        break;
    case 'DELETE':
        deleteViewing($id);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

function getViewings() {
    $db = getDB();
    $where = [];
    $params = [];
    $types = '';

    if (!empty($_GET['user_id'])) {
        $where[] = 'v.user_id = ?';
        $params[] = (int)$_GET['user_id'];
        $types .= 'i';
    }
    if (!empty($_GET['agent_id'])) {
        $where[] = 'v.agent_id = ?';
        $params[] = (int)$_GET['agent_id'];
        $types .= 'i';
    }

    $whereSQL = $where ? 'WHERE ' . implode(' AND ', $where) : '';

    $sql = "SELECT v.*,
                   p.title AS property_title, p.address, p.city, p.state,
                   CONCAT(u.first_name, ' ', u.last_name) AS agent_name
            FROM viewings v
            LEFT JOIN properties p ON v.property_id = p.property_id
            LEFT JOIN agents a     ON v.agent_id = a.agent_id
            LEFT JOIN users u      ON a.user_id = u.user_id
            $whereSQL
            ORDER BY v.viewing_date DESC, v.viewing_time DESC";

    $stmt = $db->prepare($sql);
    if ($types) $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $viewings = [];
    while ($row = $result->fetch_assoc()) {
        $viewings[] = $row;
    }
    $stmt->close();
    $db->close();
    echo json_encode($viewings);
}

function createViewing($data) {
    $db = getDB();

    $required = ['property_id', 'viewing_date', 'viewing_time', 'name', 'email'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Field '$field' is required"]);
            $db->close();
            return;
        }
    }

    $propertyId  = (int)$data['property_id'];
    $viewingDate = $data['viewing_date'];
    $viewingTime = $data['viewing_time'];
    $notes       = trim($data['notes'] ?? '');
    $name        = trim($data['name']);
    $email       = trim($data['email']);
    $phone       = trim($data['phone'] ?? '');
    $userId      = isset($data['user_id']) ? (int)$data['user_id'] : null;

    $propStmt = $db->prepare("SELECT agent_id FROM properties WHERE property_id = ?");
    $propStmt->bind_param('i', $propertyId);
    $propStmt->execute();
    $prop = $propStmt->get_result()->fetch_assoc();
    $propStmt->close();

    if (!$prop) {
        http_response_code(404);
        echo json_encode(['error' => 'Property not found']);
        $db->close();
        return;
    }

    $agentId = (int)$prop['agent_id'];


    $fullNotes = "Name: $name | Email: $email" . ($phone ? " | Phone: $phone" : "") . ($notes ? "\nNotes: $notes" : "");

    if ($userId) {
        $stmt = $db->prepare(
            "INSERT INTO viewings (user_id, property_id, agent_id, viewing_date, viewing_time, status, notes)
             VALUES (?, ?, ?, ?, ?, 'pending', ?)"
        );
        $stmt->bind_param('iiisss', $userId, $propertyId, $agentId, $viewingDate, $viewingTime, $fullNotes);
    } else {
        $stmt = $db->prepare(
            "INSERT INTO viewings (property_id, agent_id, viewing_date, viewing_time, status, notes)
             VALUES (?, ?, ?, ?, 'pending', ?)"
        );
        $stmt->bind_param('iisss', $propertyId, $agentId, $viewingDate, $viewingTime, $fullNotes);
    }

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to schedule viewing: ' . $db->error]);
        $stmt->close();
        $db->close();
        return;
    }

    $newId = $db->insert_id;
    $stmt->close();
    $db->close();

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'id'      => $newId,
        'message' => 'Your viewing has been scheduled! The agent will confirm shortly.'
    ]);
}

function updateViewing($id, $data) {
    if (!$id) { http_response_code(400); echo json_encode(['error' => 'ID required']); return; }
    $db = getDB();
    $status = $data['status'] ?? 'pending';
    $stmt = $db->prepare("UPDATE viewings SET status = ? WHERE viewing_id = ?");
    $stmt->bind_param('si', $status, $id);
    $stmt->execute();
    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
}

function deleteViewing($id) {
    if (!$id) { http_response_code(400); echo json_encode(['error' => 'ID required']); return; }
    $db = getDB();
    $stmt = $db->prepare("DELETE FROM viewings WHERE viewing_id = ?");
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
}
?>
