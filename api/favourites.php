<?php
require_once 'config.php';

$method     = $_SERVER['REQUEST_METHOD'];
$propertyId = isset($_GET['property_id']) ? (int)$_GET['property_id'] : null;
$userId     = isset($_GET['user_id'])     ? (int)$_GET['user_id']     : null;

switch ($method) {
    case 'GET':
        getFavourites($userId);
        break;
    case 'POST':
        toggleFavourite(json_decode(file_get_contents('php://input'), true));
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
}

function getFavourites($userId) {
    if (!$userId) { echo json_encode([]); return; }
    $db = getDB();
    $stmt = $db->prepare(
        "SELECT f.property_id FROM favorites f WHERE f.user_id = ?"
    );
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $ids = [];
    while ($row = $result->fetch_assoc()) {
        $ids[] = (int)$row['property_id'];
    }
    $stmt->close();
    $db->close();
    echo json_encode($ids);
}

function toggleFavourite($data) {
    $userId     = isset($data['user_id'])     ? (int)$data['user_id']     : null;
    $propertyId = isset($data['property_id']) ? (int)$data['property_id'] : null;

    if (!$userId || !$propertyId) {
        http_response_code(400);
        echo json_encode(['error' => 'user_id and property_id required']);
        return;
    }

    $db = getDB();

    // Check if already favourited
    $check = $db->prepare("SELECT favorite_id FROM favorites WHERE user_id = ? AND property_id = ?");
    $check->bind_param('ii', $userId, $propertyId);
    $check->execute();
    $exists = $check->get_result()->fetch_assoc();
    $check->close();

    if ($exists) {
        // Remove
        $del = $db->prepare("DELETE FROM favorites WHERE user_id = ? AND property_id = ?");
        $del->bind_param('ii', $userId, $propertyId);
        $del->execute();
        $del->close();
        $db->close();
        echo json_encode(['success' => true, 'action' => 'removed']);
    } else {
        // Add
        $ins = $db->prepare("INSERT INTO favorites (user_id, property_id) VALUES (?, ?)");
        $ins->bind_param('ii', $userId, $propertyId);
        $ins->execute();
        $ins->close();
        $db->close();
        echo json_encode(['success' => true, 'action' => 'added']);
    }
}
?>
