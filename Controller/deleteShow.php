<?php
// Manager: delete a show. A show that has bookings cannot be deleted.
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
    echo json_encode(['success' => false, 'message' => 'Invalid show']);
    exit;
}

try {
    $pdo  = db();
    $stmt = $pdo->prepare('SELECT id FROM shows WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    if (!$stmt->fetch()) {
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Show not found']);
        exit;
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) AS c FROM bookings WHERE show_id = ?');
    $stmt->execute([$id]);
    if ((int) $stmt->fetch()['c'] > 0) {
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'This show has bookings, so it cannot be deleted.']);
        exit;
    }

    $stmt = $pdo->prepare('DELETE FROM shows WHERE id = ?');
    $stmt->execute([$id]);
} catch (PDOException $ex) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $ex->getMessage()]);
    exit;
}

echo json_encode(['success' => true, 'message' => 'Show deleted successfully', 'id' => $id]);
