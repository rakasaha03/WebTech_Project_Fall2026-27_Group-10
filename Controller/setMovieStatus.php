<?php
// Manager: change a movie's status (Now Showing <-> Coming Soon) with one click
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

$id     = (int) ($_POST['id'] ?? 0);
$status = trim($_POST['status'] ?? '');

if ($id <= 0 || !in_array($status, ['now_showing', 'coming_soon'], true)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid movie or status']);
    exit;
}

try {
    $pdo  = db();
    $stmt = $pdo->prepare('SELECT id FROM movies WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Movie not found']);
        exit;
    }

    $stmt = $pdo->prepare('UPDATE movies SET status = ? WHERE id = ?');
    $stmt->execute([$status, $id]);
} catch (PDOException $ex) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $ex->getMessage()]);
    exit;
}

echo json_encode([
    'success' => true,
    'message' => $status === 'now_showing' ? 'Movie is now Now Showing' : 'Movie moved to Coming Soon',
    'id'      => $id,
    'status'  => $status,
]);
