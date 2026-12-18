<?php
// Manager: edit a movie (change the name, optionally upload a new poster)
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

$id    = (int) ($_POST['id'] ?? 0);
$title = trim($_POST['title'] ?? '');
$errors = [];

if ($id <= 0) {
    $errors['id'] = 'Invalid movie';
}

if ($title === '') {
    $errors['title'] = 'Movie name is required';
} elseif (mb_strlen($title) < 2) {
    $errors['title'] = 'Movie name must be at least 2 characters';
} elseif (mb_strlen($title) > 150) {
    $errors['title'] = 'Movie name is too long';
}

// Poster is optional: if no new file is uploaded, the old poster is kept
$file = $_FILES['poster'] ?? null;
$hasNewPoster = $file && ($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
$ext = '';

if ($hasNewPoster) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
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
}

if ($errors) {
    fail($errors);
}

try {
    $pdo  = db();
    $stmt = $pdo->prepare('SELECT id, title, image, status FROM movies WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $movie = $stmt->fetch();

    if (!$movie) {
        fail(['id' => 'Movie not found'], 404);
    }

    $image = $movie['image'];

    if ($hasNewPoster) {
        $image = 'movie_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $target = __DIR__ . '/../Images/' . $image;
        if (!move_uploaded_file($file['tmp_name'], $target)) {
            fail(['poster' => 'Could not save the poster. Please try again'], 500);
        }

        // Delete the old uploaded poster (the default seed posters are kept)
        $seedPosters = ['inception.jpg', 'interstellar.jpg', 'darkknight.jpg', 'avatar.jpg'];
        if ($movie['image'] !== $image && !in_array($movie['image'], $seedPosters, true)) {
            @unlink(__DIR__ . '/../Images/' . basename($movie['image']));
        }
    }

    $stmt = $pdo->prepare('UPDATE movies SET title = ?, image = ? WHERE id = ?');
    $stmt->execute([$title, $image, $id]);
} catch (PDOException $ex) {
    fail(['title' => 'Database error: ' . $ex->getMessage()], 500);
}

echo json_encode([
    'success' => true,
    'message' => 'Movie updated successfully',
    'movie'   => ['id' => $id, 'title' => $title, 'image' => $image, 'status' => $movie['status']],
]);
