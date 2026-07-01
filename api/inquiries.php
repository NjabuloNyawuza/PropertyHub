<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$id     = isset($_GET['id']) ? (int)$_GET['id'] : null;
$action = $_GET['action'] ?? '';

switch ($method) {
    case 'GET':
        getInquiries();
        break;
    case 'POST':
        createInquiry(json_decode(file_get_contents('php://input'), true));
        break;
    case 'PUT':
        if ($action === 'resolve') {
            resolveInquiry($id);
        } else {
            updateInquiryStatus($id, json_decode(file_get_contents('php://input'), true));
        }
        break;
    case 'DELETE':
        deleteInquiry($id);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

// Get all inquiries (admin use)
function getInquiries() {
    $db = getDB();

    $sql = "SELECT i.*,
                   p.title AS property_title,
                   CONCAT(u.first_name, ' ', u.last_name) AS agent_name
            FROM inquiries i
            LEFT JOIN properties p ON i.property_id = p.property_id
            LEFT JOIN agents a     ON i.agent_id    = a.agent_id
            LEFT JOIN users u      ON a.user_id     = u.user_id
            ORDER BY i.created_at DESC";

    $result    = $db->query($sql);
    $inquiries = [];

    while ($row = $result->fetch_assoc()) {
        $inquiries[] = [
            'id'             => (int)$row['inquiry_id'],
            'propertyId'     => (int)$row['property_id'],
            'agentId'        => (int)$row['agent_id'],
            'name'           => $row['name'],
            'email'          => $row['email'],
            'phone'          => $row['phone'] ?? '',
            'message'        => $row['message'],
            'status'         => $row['status'],
            'response'       => $row['response'] ?? '',
            'createdAt'      => $row['created_at'],
            'respondedAt'    => $row['responded_at'],
            'propertyTitle'  => $row['property_title'] ?? 'Unknown Property',
            'agentName'      => $row['agent_name']     ?? 'Unknown Agent',
        ];
    }

    $db->close();
    echo json_encode($inquiries);
}

// Create inquiry (contact form submission)

function createInquiry($data) {
    $db = getDB();

    // Validate required fields
    $required = ['name', 'email', 'message'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Field '$field' is required"]);
            $db->close();
            return;
        }
    }

    $name    = trim($data['name']);
    $email   = trim(strtolower($data['email']));
    $phone   = trim($data['phone']   ?? '');
    $message = trim($data['message']);
    $subject = trim($data['subject'] ?? '');

    // If no propertyId given (general contact form), use property 1 as default
    // and assign to agent 1 — this keeps the FK constraint happy
    $propertyId = isset($data['propertyId']) ? (int)$data['propertyId'] : 1;
    $agentId    = isset($data['agentId'])    ? (int)$data['agentId']    : 1;
    $userId     = isset($data['userId'])     ? (int)$data['userId']     : null;

    // Verify property exists, get its agent if not specified
    $propStmt = $db->prepare(
        "SELECT agent_id FROM properties WHERE property_id = ?"
    );
    $propStmt->bind_param('i', $propertyId);
    $propStmt->execute();
    $propResult = $propStmt->get_result();
    $property   = $propResult->fetch_assoc();
    $propStmt->close();

    if ($property) {
        $agentId = (int)$property['agent_id'];
    }

    if ($subject) {
        $message = "Subject: $subject\n\n$message";
    }

    if ($userId) {
        $stmt = $db->prepare(
            "INSERT INTO inquiries (user_id, property_id, agent_id, name, email, phone, message, status)
             VALUES (?, ?, ?, ?, ?, ?, ?, 'new')"
        );
        $stmt->bind_param('iiissss', $userId, $propertyId, $agentId, $name, $email, $phone, $message);
    } else {
        $stmt = $db->prepare(
            "INSERT INTO inquiries (property_id, agent_id, name, email, phone, message, status)
             VALUES (?, ?, ?, ?, ?, ?, 'new')"
        );
        $stmt->bind_param('iissss', $propertyId, $agentId, $name, $email, $phone, $message);
    }

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to submit inquiry. Please try again.']);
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
        'message' => 'Your message has been received. We will be in touch shortly.'
    ]);
}

// Resolve inquiry
function resolveInquiry($id) {
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Inquiry ID required']);
        return;
    }

    $db   = getDB();
    $stmt = $db->prepare(
        "UPDATE inquiries SET status = 'responded', responded_at = NOW()
         WHERE inquiry_id = ?"
    );
    $stmt->bind_param('i', $id);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update inquiry']);
        $stmt->close();
        $db->close();
        return;
    }

    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
}

//  Update inquiry status
function updateInquiryStatus($id, $data) {
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Inquiry ID required']);
        return;
    }

    $db     = getDB();
    $status   = $data['status']   ?? 'read';
    $response = $data['response'] ?? null;

    if ($response) {
        $stmt = $db->prepare(
            "UPDATE inquiries SET status = ?, response = ?, responded_at = NOW()
             WHERE inquiry_id = ?"
        );
        $stmt->bind_param('ssi', $status, $response, $id);
    } else {
        $stmt = $db->prepare(
            "UPDATE inquiries SET status = ? WHERE inquiry_id = ?"
        );
        $stmt->bind_param('si', $status, $id);
    }

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to update inquiry']);
        $stmt->close();
        $db->close();
        return;
    }

    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
}

//  Delete inquiry
function deleteInquiry($id) {
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Inquiry ID required']);
        return;
    }

    $db   = getDB();
    $stmt = $db->prepare("DELETE FROM inquiries WHERE inquiry_id = ?");
    $stmt->bind_param('i', $id);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Failed to delete inquiry']);
        $stmt->close();
        $db->close();
        return;
    }

    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
}
?>