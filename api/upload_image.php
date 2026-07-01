<?php
require_once 'config.php';

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

if (empty($_POST['property_id'])) {
    http_response_code(400);
    echo json_encode(['error' => 'property_id is required']);
    exit;
}

if (!isset($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
    http_response_code(400);
    $uploadErrors = [
        UPLOAD_ERR_INI_SIZE   => 'File exceeds upload_max_filesize.',
        UPLOAD_ERR_FORM_SIZE  => 'File exceeds MAX_FILE_SIZE.',
        UPLOAD_ERR_PARTIAL    => 'File was only partially uploaded.',
        UPLOAD_ERR_NO_FILE    => 'No file was uploaded.',
        UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder.',
        UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
        UPLOAD_ERR_EXTENSION  => 'Upload blocked by PHP extension.',
    ];
    $code = $_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE;
    echo json_encode(['error' => $uploadErrors[$code] ?? 'Unknown upload error.']);
    exit;
}

$propertyId   = (int)$_POST['property_id'];
$isPrimary    = isset($_POST['is_primary'])    ? (int)$_POST['is_primary']    : 0;
$displayOrder = isset($_POST['display_order']) ? (int)$_POST['display_order'] : 1;


$allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
$finfo        = new finfo(FILEINFO_MIME_TYPE);
$mimeType     = $finfo->file($_FILES['image']['tmp_name']);

if (!in_array($mimeType, $allowedMimes)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid file type. Allowed: JPG, PNG, WEBP, GIF']);
    exit;
}

if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
    http_response_code(400);
    echo json_encode(['error' => 'File too large. Maximum 5 MB.']);
    exit;
}

$projectRoot = realpath(dirname(__FILE__) . '/../');
$uploadDir   = $projectRoot . '/images/properties/';

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

if (!is_writable($uploadDir)) {
    chmod($uploadDir, 0777);
}

if (!is_writable($uploadDir)) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Upload folder is not writable. Please run this command in your Terminal to fix it: chmod -R 777 "' . $uploadDir . '"'
    ]);
    exit;
}

$mimeToExt = [
    'image/jpeg' => 'jpg',
    'image/png'  => 'png',
    'image/webp' => 'webp',
    'image/gif'  => 'gif',
];
$ext      = $mimeToExt[$mimeType] ?? 'jpg';
$filename = 'property_' . $propertyId . '_' . uniqid() . '.' . $ext;
$destPath = $uploadDir . $filename;

if (!move_uploaded_file($_FILES['image']['tmp_name'], $destPath)) {
    http_response_code(500);
    echo json_encode(['error' => 'move_uploaded_file() failed. dest: ' . $destPath]);
    exit;
}

$imageUrl = 'images/properties/' . $filename;

$db   = getDB();
$stmt = $db->prepare(
    "INSERT INTO property_images (property_id, image_url, is_primary, display_order)
     VALUES (?, ?, ?, ?)"
);

if (!$stmt) {
    http_response_code(500);
    echo json_encode(['error' => 'DB prepare failed: ' . $db->error]);
    $db->close();
    exit;
}

$stmt->bind_param('isii', $propertyId, $imageUrl, $isPrimary, $displayOrder);

if (!$stmt->execute()) {
    http_response_code(500);
    echo json_encode(['error' => 'DB insert failed: ' . $stmt->error]);
    $stmt->close();
    $db->close();
    exit;
}

$imageId = $db->insert_id;
$stmt->close();
$db->close();

http_response_code(201);
echo json_encode([
    'success'   => true,
    'image_id'  => $imageId,
    'image_url' => $imageUrl,
]);
