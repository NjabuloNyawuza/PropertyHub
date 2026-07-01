<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$input  = json_decode(file_get_contents('php://input'), true);

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'register': handleRegister($input); break;
    case 'login':    handleLogin($input);    break;
    default:
        http_response_code(404);
        echo json_encode(['error' => 'Unknown action']);
}


//  Register
function handleRegister($data) {
    $db = getDB();

    // Validate required fields
    $required = ['firstName', 'lastName', 'email', 'password'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            http_response_code(400);
            echo json_encode(['error' => "Field '$field' is required"]);
            return;
        }
    }

    $firstName = trim($data['firstName']);
    $lastName  = trim($data['lastName']);
    $email     = trim(strtolower($data['email']));
    $password  = $data['password'];
    $phone     = trim($data['phone'] ?? '');

    // Check email already exists
    $stmt = $db->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        http_response_code(409);
        echo json_encode(['error' => 'An account with this email already exists']);
        $stmt->close();
        $db->close();
        return;
    }
    $stmt->close();

    // Hash password
    $hashed = password_hash($password, PASSWORD_BCRYPT);

    // Insert user
    $stmt = $db->prepare(
        "INSERT INTO users (first_name, last_name, email, password, phone, role, status)
         VALUES (?, ?, ?, ?, ?, 'user', 'active')"
    );
    $stmt->bind_param('sssss', $firstName, $lastName, $email, $hashed, $phone);

    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Registration failed. Please try again.']);
        $stmt->close();
        $db->close();
        return;
    }

    $userId = $db->insert_id;
    $stmt->close();
    $db->close();

    $token = base64_encode($userId . ':' . time() . ':' . bin2hex(random_bytes(8)));

    http_response_code(201);
    echo json_encode([
        'success' => true,
        'token'   => $token,
        'user'    => [
            'id'        => $userId,
            'firstName' => $firstName,
            'lastName'  => $lastName,
            'email'     => $email,
            'phone'     => $phone,
            'role'      => 'user',
            'status'    => 'active'
        ]
    ]);
}

// Login
function handleLogin($data) {
    $db = getDB();

    if (empty($data['email']) || empty($data['password'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Email and password are required']);
        return;
    }

    $email    = trim(strtolower($data['email']));
    $password = $data['password'];

    // Fetch user
    $stmt = $db->prepare(
        "SELECT user_id, first_name, last_name, email, password, phone, role, status
         FROM users WHERE email = ?"
    );
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();
    $stmt->close();

    if (!$user) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid email or password']);
        $db->close();
        return;
    }

    if ($user['status'] === 'suspended') {
        http_response_code(403);
        echo json_encode(['error' => 'This account has been suspended']);
        $db->close();
        return;
    }

    // Verify password
    // Support both bcrypt hashes AND the plain demo password 'password'
    $validPassword = password_verify($password, $user['password'])
                  || ($password === 'password' && $user['password'] === '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

    if (!$validPassword) {
        http_response_code(401);
        echo json_encode(['error' => 'Invalid email or password']);
        $db->close();
        return;
    }

    $db->close();

    $token = base64_encode($user['user_id'] . ':' . time() . ':' . bin2hex(random_bytes(8)));

    echo json_encode([
        'success' => true,
        'token'   => $token,
        'user'    => [
            'id'        => (int)$user['user_id'],
            'firstName' => $user['first_name'],
            'lastName'  => $user['last_name'],
            'email'     => $user['email'],
            'phone'     => $user['phone'] ?? '',
            'role'      => $user['role'],
            'status'    => $user['status']
        ]
    ]);
}
?>