<?php
// Returns the Manager Home data from the database as JSON (only when logged in)
require_once __DIR__ . '/db.php';
session_start();
header('Content-Type: application/json');
header('Cache-Control: no-store');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['loggedIn' => false]);
    exit;
}

try {
    $pdo = db();

    // Today's Summary (today's shows only)
    $summary = $pdo->query(
        'SELECT COUNT(DISTINCT s.movie_id) AS movies,
                COUNT(*) AS shows,
                COALESCE(SUM(s.total_seats - s.seats_left), 0) AS tickets
         FROM shows s
         WHERE s.show_date = CURDATE()'
    )->fetch();
    $summary = [
        'movies'  => (int) $summary['movies'],
        'shows'   => (int) $summary['shows'],
        'tickets' => (int) $summary['tickets'],
    ];

    // Ongoing + upcoming shows + show schedule (from today onwards, ordered by date)
    $shows = $pdo->query(
        'SELECT s.id, s.hall, s.show_date, s.show_time, s.price,
                s.total_seats, s.seats_left, s.movie_id, m.title, m.image, m.status
         FROM shows s
         JOIN movies m ON m.id = s.movie_id
         WHERE s.show_date >= CURDATE()
         ORDER BY s.show_date, s.show_time'
    )->fetchAll();

    foreach ($shows as &$s) {
        $s['id']          = (int) $s['id'];
        $s['movie_id']    = (int) $s['movie_id'];
        $s['price']       = (int) $s['price'];
        $s['total_seats'] = (int) $s['total_seats'];
        $s['seats_left']  = (int) $s['seats_left'];
        $s['sold']        = $s['total_seats'] - $s['seats_left'];
        $s['time']        = date('h:i A', strtotime($s['show_time']));
        $s['date']        = date('d M Y', strtotime($s['show_date']));
    }
    unset($s);

    // All movies (to manage Now Showing / Coming Soon)
    $movies = $pdo->query(
        'SELECT m.id, m.title, m.image, m.status, COUNT(s.id) AS show_count
         FROM movies m
         LEFT JOIN shows s ON s.movie_id = m.id
         GROUP BY m.id, m.title, m.image, m.status
         ORDER BY m.title'
    )->fetchAll();

    foreach ($movies as &$mv) {
        $mv['id']         = (int) $mv['id'];
        $mv['show_count'] = (int) $mv['show_count'];
    }
    unset($mv);

    echo json_encode(['loggedIn' => true, 'summary' => $summary, 'shows' => $shows, 'movies' => $movies]);
} catch (PDOException $ex) {
    http_response_code(500);
    echo json_encode(['loggedIn' => true, 'error' => 'Database error: ' . $ex->getMessage()]);
}
