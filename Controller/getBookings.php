<?php
// Manager: list of all bookings (customer, movie, seats, payment status)
// Filter: ?date=YYYY-MM-DD & movie_id=123 & customer=part of name/email
require_once __DIR__ . '/db.php';
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-store');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'loggedIn' => false]);
    exit;
}

$date     = trim($_GET['date'] ?? '');
$movieId  = (int) ($_GET['movie_id'] ?? 0);
$customer = trim($_GET['customer'] ?? '');

$where  = [];
$params = [];

if ($date !== '' && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    $where[]  = 's.show_date = ?';
    $params[] = $date;
}

if ($movieId > 0) {
    $where[]  = 's.movie_id = ?';
    $params[] = $movieId;
}

if ($customer !== '') {
    $where[]  = '(b.customer_name LIKE ? OR b.customer_email LIKE ?)';
    $params[] = '%' . $customer . '%';
    $params[] = '%' . $customer . '%';
}

$sql = 'SELECT b.id, b.customer_name, b.customer_email, b.seats, b.seat_count,
               b.total_amount, b.payment_status, b.booking_status, b.created_at,
               s.show_date, s.show_time, s.hall, m.title AS movie_title
        FROM bookings b
        JOIN shows s ON s.id = b.show_id
        JOIN movies m ON m.id = s.movie_id';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY b.created_at DESC, b.id DESC LIMIT 200';

try {
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $bookings = $stmt->fetchAll();

    foreach ($bookings as &$b) {
        $b['id']           = (int) $b['id'];
        $b['seat_count']   = (int) $b['seat_count'];
        $b['total_amount'] = (int) $b['total_amount'];
        $b['time']         = date('h:i A', strtotime($b['show_time']));
        $b['date']         = date('d M Y', strtotime($b['show_date']));
        $b['booked_on']    = date('d M Y', strtotime($b['created_at']));
    }
} catch (PDOException $ex) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $ex->getMessage()]);
    exit;
}

echo json_encode(['success' => true, 'bookings' => $bookings, 'count' => count($bookings)]);
