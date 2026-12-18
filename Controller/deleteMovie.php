<?php
// Manager: delete a movie. A movie that has bookings cannot be deleted (to keep the booking history).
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

$id = (int) ($_POST['id'] ?? 0);
if ($id <= 0) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid movie']);
    exit;
}

try {
    $pdo  = db();
    $stmt = $pdo->prepare('SELECT id, image FROM movies WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $movie = $stmt->fetch();

    if (!$movie) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Movie not found']);
        exit;
    }

    $stmt = $pdo->prepare(
        'SELECT COUNT(*) AS c FROM bookings b JOIN shows s ON s.id = b.show_id WHERE s.movie_id = ?'
    );
    $stmt->execute([$id]);
    if ((int) $stmt->fetch()['c'] > 0) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'This movie has bookings, so it cannot be deleted.']);
        exit;
    }

    $stmt = $pdo->prepare('DELETE FROM movies WHERE id = ?');
    $stmt->execute([$id]); // its shows are removed automatically (ON DELETE CASCADE)

    $seedPosters = ['inception.jpg', 'interstellar.jpg', 'darkknight.jpg', 'avatar.jpg'];
    if (!in_array($movie['image'], $seedPosters, true)) {
        @unlink(__DIR__ . '/../Images/' . basename($movie['image']));
    }
} catch (PDOException $ex) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $ex->getMessage()]);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Movie deleted successfully', 'id' => $id]);
