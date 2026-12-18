<?php
// Manager: cancel a booking or approve a refund
// - cancel: booking_status = Cancelled, the show's seats_left increases again
// - refund: payment_status = Refunded + booking_status = Cancelled, seats are released again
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
$action = trim($_POST['action'] ?? '');

if ($id <= 0 || !in_array($action, ['cancel', 'refund'], true)) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Invalid booking or action']);
    exit;
}

$pdo = db();
try {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare(
        'SELECT b.*, s.total_seats, s.seats_left
         FROM bookings b JOIN shows s ON s.id = b.show_id
         WHERE b.id = ? LIMIT 1 FOR UPDATE'
    );
    $stmt->execute([$id]);
    $booking = $stmt->fetch();

    if (!$booking) {
        $pdo->rollBack();
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Booking not found']);
        exit;
    }

    if ($booking['booking_status'] === 'Cancelled') {
        $pdo->rollBack();
        http_response_code(409);
        echo json_encode(['success' => false, 'message' => 'Booking is already cancelled.']);
        exit;
    }

    if ($action === 'refund') {
        if ($booking['payment_status'] !== 'Paid') {
            $pdo->rollBack();
            http_response_code(409);
            echo json_encode(['success' => false, 'message' => 'Only paid bookings can be refunded.']);
            exit;
        }
        $stmt = $pdo->prepare(
            "UPDATE bookings SET payment_status = 'Refunded', booking_status = 'Cancelled' WHERE id = ?"
        );
        $stmt->execute([$id]);
        $message = 'Refund approved. Payment marked as Refunded.';
    } else {
        $stmt = $pdo->prepare("UPDATE bookings SET booking_status = 'Cancelled' WHERE id = ?");
        $stmt->execute([$id]);
        $message = 'Booking cancelled successfully.';
    }

    // After a cancel/refund the tickets become available again for the show
    $stmt = $pdo->prepare(
        'UPDATE shows SET seats_left = LEAST(total_seats, seats_left + ?) WHERE id = ?'
    );
    $stmt->execute([(int) $booking['seat_count'], (int) $booking['show_id']]);

    $pdo->commit();
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $ex->getMessage()]);
    exit;
}

echo json_encode(['success' => true, 'message' => $message, 'id' => $id, 'action' => $action]);
