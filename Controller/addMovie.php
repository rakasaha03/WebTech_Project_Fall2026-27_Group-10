<?php
// Manager: add a new movie (name + poster upload) -> inserted into the database
require_once __DIR__ . '/db.php';
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-store');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

function fail(array $errors, int $code = 422)
{
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => 'Please fix the errors below', 'errors' => $errors]);
    exit;
}

// ---------- Validation: Movie name ----------
$title  = trim($_POST['title'] ?? '');
$errors = [];

if ($title === '') {
    $errors['title'] = 'Movie name is required';
} elseif (mb_strlen($title) < 2) {
    $errors['title'] = 'Movie name must be at least 2 characters';
} elseif (mb_strlen($title) > 150) {
    $errors['title'] = 'Movie name is too long';
}

// ---------- Validation: Poster file ----------
$file = $_FILES['poster'] ?? null;
$ext  = '';

if (!$file || ($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
    $errors['poster'] = 'Poster is required';
} elseif ($file['error'] !== UPLOAD_ERR_OK) {
    $errors['poster'] = 'Poster upload failed. Please try again';
} else {
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true)) {
        $errors['poster'] = 'Only JPG, PNG or WEBP poster is allowed';
    } elseif ($file['size'] > 2 * 1024 * 1024) {
        $errors['poster'] = 'Poster must be within 2 MB';
    } elseif (@getimagesize($file['tmp_name']) === false) {
        $errors['poster'] = 'Uploaded file is not a valid image';
    }
}

if ($errors) {
    fail($errors);
}

// ---------- Save the poster in the Images/ folder ----------
$filename = 'movie_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
$target   = __DIR__ . '/../Images/' . $filename;

if (!move_uploaded_file($file['tmp_name'], $target)) {
    fail(['poster' => 'Could not save the poster. Please try again'], 500);
}

// ---------- Insert into the database (a new movie defaults to coming_soon) ----------
try {
    $pdo  = db();
    $stmt = $pdo->prepare("INSERT INTO movies (title, image, status) VALUES (?, ?, 'coming_soon')");
    $stmt->execute([$title, $filename]);
    $id = (int) $pdo->lastInsertId();
} catch (PDOException $ex) {
    @unlink($target);
    fail(['poster' => 'Database error: ' . $ex->getMessage()], 500);
}

http_response_code(201);
echo json_encode([
    'success' => true,
    'message' => 'Movie added successfully',
    'movie'   => ['id' => $id, 'title' => $title, 'image' => $filename, 'status' => 'coming_soon'],
]);
