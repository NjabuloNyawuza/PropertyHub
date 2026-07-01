<?php
// Copy this file to config.php and fill in your real credentials.
// config.php is gitignored and will never be committed.

define('DB_HOST', getenv('DB_HOST') ?: 'your-db-host-here');
define('DB_USER', getenv('DB_USER') ?: 'your-db-username-here');
define('DB_PASS', getenv('DB_PASS') ?: 'your-db-password-here');
define('DB_NAME', getenv('DB_NAME') ?: 'your-db-name-here');

function getDB() {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    if ($conn->connect_error) {
        http_response_code(500);
        die(json_encode(['error' => 'Database connection failed: ' . $conn->connect_error]));
    }
    $conn->set_charset('utf8mb4');
    return $conn;
}

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
?>
