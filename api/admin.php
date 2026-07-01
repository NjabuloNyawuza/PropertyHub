<?php
ini_set('display_errors', 0); 
error_reporting(E_ALL);

require_once 'config.php';

header('Content-Type: application/json; charset=utf-8');

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

try {
    switch ($action) {
        case 'stats':    
            getStats();    
            break;
        case 'users':    
            handleUsers($method);   
            break;
        case 'agents':   
            handleAgents($method);  
            break;
        default:
            http_response_code(404);
            echo json_encode(['success' => false, 'error' => 'Unknown action']);
            exit();
    }
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'error' => 'Server Error: ' . $e->getMessage()]);
    exit();
}

//  Dashboard stats

function getStats() {
    $db = getDB();
    if (!$db) {
        throw new Exception("Database connection failed. Check your config.php settings.");
    }

    $r = $db->query("SELECT COUNT(*) AS cnt FROM properties WHERE status != 'inactive'");
    $totalProperties = $r ? (int)$r->fetch_assoc()['cnt'] : 0;

    $r = $db->query("SELECT COUNT(*) AS cnt FROM users WHERE status = 'active'");
    $totalUsers = $r ? (int)$r->fetch_assoc()['cnt'] : 0;

    $r = $db->query("SELECT COUNT(*) AS cnt FROM inquiries WHERE status = 'new'");
    $newInquiries = $r ? (int)$r->fetch_assoc()['cnt'] : 0;

    $r = $db->query("SELECT COALESCE(SUM(price), 0) AS total FROM properties WHERE listing_type = 'sale' AND status = 'active'");
    $totalValue = $r ? (float)$r->fetch_assoc()['total'] : 0.0;

    $r = $db->query("SELECT COUNT(*) AS cnt FROM viewings WHERE status = 'pending'");
    $pendingViewings = $r ? (int)$r->fetch_assoc()['cnt'] : 0;

    $r = $db->query("SELECT COUNT(*) AS cnt FROM agents");
    $totalAgents = $r ? (int)$r->fetch_assoc()['cnt'] : 0;

    $db->close();

    echo json_encode([
        'total_properties'    => $totalProperties,
        'total_users'         => $totalUsers,
        'new_inquiries'       => $newInquiries,
        'total_portfolio_value' => $totalValue,
        'pending_viewings'    => $pendingViewings,
        'total_agents'        => $totalAgents,
    ]);
    exit();
}

// USERS MANAGEMENT Users management

function handleUsers($method) {
    $rawData = file_get_contents('php://input');
    $jsonData = json_decode($rawData, true) ?? [];

    $id = null;
    if (isset($_GET['id']) && $_GET['id'] !== '') {
        $id = (int)$_GET['id'];
    } elseif (isset($jsonData['id'])) {
        $id = (int)$jsonData['id'];
    } elseif (isset($jsonData['user_id'])) {
        $id = (int)$jsonData['user_id'];
    }

    switch ($method) {
        case 'GET':    
            getUsers();           
            break;
        case 'POST':   
            createUser($jsonData); 
            break;
        case 'PUT':    
            updateUser($id, $jsonData); 
            break;
        case 'DELETE': 
            deleteUser($id);      
            break;
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'Method not allowed']);
            exit();
    }
}

function getUsers() {
    $db = getDB();
    if (!$db) throw new Exception("Database connection failed.");

    $result = $db->query(
        "SELECT user_id, first_name, last_name, email, phone, role, status, created_at
         FROM users ORDER BY created_at DESC"
    );

    if (!$result) {
        throw new Exception("Users table query failed: " . $db->error);
    }

    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = [
            'id'        => (int)$row['user_id'],
            'firstName' => $row['first_name'],
            'lastName'  => $row['last_name'],
            'email'     => $row['email'],
            'phone'     => $row['phone'] ?? '',
            'role'      => $row['role'],
            'status'    => $row['status'],
            'createdAt' => $row['created_at'],
        ];
    }

    $db->close();
    echo json_encode($users);
    exit();
}

function createUser($data) {
    $db = getDB();
    if (!$db) throw new Exception("Database connection failed.");

    $required = ['firstName', 'lastName', 'email', 'role'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => "Field '$field' is required"]);
            exit();
        }
    }

    $firstName = trim($data['firstName']);
    $lastName  = trim($data['lastName']);
    $email     = trim(strtolower($data['email']));
    $role      = $data['role'];
    $status    = $data['status'] ?? 'active';
    $phone     = $data['phone'] ?? '';
    $password  = password_hash('changeme123', PASSWORD_BCRYPT);

    $stmt = $db->prepare(
        "INSERT INTO users (first_name, last_name, email, password, phone, role, status)
         VALUES (?, ?, ?, ?, ?, ?, ?)"
    );
    
    if (!$stmt) {
        throw new Exception("Prepare statement failed: " . $db->error);
    }

    $stmt->bind_param('sssssss', $firstName, $lastName, $email, $password, $phone, $role, $status);

    if (!$stmt->execute()) {
        http_response_code(409);
        echo json_encode(['success' => false, 'error' => 'Email address already exists']);
        $stmt->close();
        $db->close();
        exit();
    }

    $newId = $db->insert_id;
    $stmt->close();
    $db->close();

    http_response_code(201);
    echo json_encode(['success' => true, 'id' => $newId]);
    exit();
}

function updateUser($id, $data) {
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'User ID required']);
        exit();
    }

    $db = getDB();
    if (!$db) throw new Exception("Database connection failed.");

    $firstName = $data['firstName'] ?? '';
    $lastName  = $data['lastName']  ?? '';
    $email     = trim(strtolower($data['email'] ?? ''));
    $role      = $data['role']      ?? 'user';
    $status    = $data['status']    ?? 'active';
    $phone     = $data['phone']     ?? '';

    $stmt = $db->prepare(
        "UPDATE users SET first_name=?, last_name=?, email=?, phone=?, role=?, status=?
         WHERE user_id=?"
    );

    if (!$stmt) {
        throw new Exception("Prepare statement failed: " . $db->error);
    }

    $stmt->bind_param('ssssssi', $firstName, $lastName, $email, $phone, $role, $status, $id);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Failed to update user profile record / email duplicate']);
        $stmt->close();
        $db->close();
        exit();
    }

    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
    exit();
}

function deleteUser($id) {
    if (!$id) {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'User ID required']);
        exit();
    }

    $db = getDB();
    if (!$db) throw new Exception("Database connection failed.");

    $stmt = $db->prepare("DELETE FROM users WHERE user_id = ?");
    
    if (!$stmt) {
        throw new Exception("Prepare statement failed: " . $db->error);
    }

    $stmt->bind_param('i', $id);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['success' => false, 'error' => 'Failed to delete user']);
        $stmt->close();
        $db->close();
        exit();
    }

    $stmt->close();
    $db->close();
    echo json_encode(['success' => true]);
    exit();
}

function handleAgents($method) {
    include_once 'agents.php';
}
?>