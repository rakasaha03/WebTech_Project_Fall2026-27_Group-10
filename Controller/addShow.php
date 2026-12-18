<?php
// Manager: add a new show (movie, date, time, hall, price) -> inserted into the database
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

$movieId   = (int) ($_POST['movie_id'] ?? 0);
$showDate  = trim($_POST['show_date'] ?? '');
$showTime  = trim($_POST['show_time'] ?? '');
$hall      = trim($_POST['hall'] ?? '');
$priceRaw  = trim($_POST['price'] ?? '');
$seatsRaw  = trim($_POST['total_seats'] ?? '');
$errors    = [];

// ---------- Validation ----------
if ($movieId <= 0) {
    $errors['movie_id'] = 'Please select a movie';
}

if ($showDate === '') {
    $errors['show_date'] = 'Show date is required';
} elseif (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $showDate) || strtotime($showDate) === false) {
    $errors['show_date'] = 'Please enter a valid date';
} elseif ($showDate < date('Y-m-d')) {
    $errors['show_date'] = 'Show date cannot be in the past';
}

if ($showTime === '') {
    $errors['show_time'] = 'Show time is required';
} elseif (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $showTime)) {
    $errors['show_time'] = 'Please enter a valid time';
}

if ($hall === '') {
    $errors['hall'] = 'Hall is required';
} elseif (mb_strlen($hall) > 50) {
    $errors['hall'] = 'Hall name is too long';
}

$price = 0;
if ($priceRaw === '') {
    $errors['price'] = 'Ticket price is required';
} elseif (!ctype_digit($priceRaw) || (int) $priceRaw <= 0) {
    $errors['price'] = 'Ticket price must be a positive number';
} elseif ((int) $priceRaw > 100000) {
    $errors['price'] = 'Ticket price is too large';
} else {
    $price = (int) $priceRaw;
}

$totalSeats = 100;
if ($seatsRaw !== '') {
    if (!ctype_digit($seatsRaw) || (int) $seatsRaw <= 0 || (int) $seatsRaw > 1000) {
        $errors['total_seats'] = 'Total seats must be between 1 and 1000';
    } else {
        $totalSeats = (int) $seatsRaw;
    }
}

if ($errors) {
    fail($errors);
}

// Convert HH:MM to HH:MM:SS
if (strlen($showTime) === 5) {
    $showTime .= ':00';
}

try {
    $pdo  = db();
    $stmt = $pdo->prepare('SELECT id FROM movies WHERE id = ? LIMIT 1');
    $stmt->execute([$movieId]);
    if (!$stmt->fetch()) {
        fail(['movie_id' => 'Selected movie does not exist'], 422);
    }

    $stmt = $pdo->prepare(
        'INSERT INTO shows (movie_id, show_date, hall, show_time, price, total_seats, seats_left)
         VALUES (?, ?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$movieId, $showDate, $hall, $showTime, $price, $totalSeats, $totalSeats]);
    $id = (int) $pdo->lastInsertId();
} catch (PDOException $ex) {
    fail(['hall' => 'Database error: ' . $ex->getMessage()], 500);
}

http_response_code(201);
echo json_encode([
    'success' => true,
    'message' => 'Show added successfully',
    'show'    => [
        'id'          => $id,
        'movie_id'    => $movieId,
        'show_date'   => $showDate,
        'hall'        => $hall,
        'show_time'   => $showTime,
        'price'       => $price,
        'total_seats' => $totalSeats,
    ],
]);
