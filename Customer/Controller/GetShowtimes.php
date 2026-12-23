<?php
require_once __DIR__ . "/../Model/db.php";
session_start();
if (empty($_SESSION["customer_loged_in"])) {
    echo '<option value="">Please log in first</option>';
    exit();
}
$movieId = (int)($_POST["movie_id"] ?? 0);
$date = $_POST["show_date"] ?? "";
if ($movieId < 1 || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    echo '<option value="">Choose a movie and date first</option>';
    exit();
}
$db = new Database();
$shows = $db->getAvailableShows($movieId, $date);
if (!$shows) {
    echo '<option value="">No showtimes available for this date</option>';
    exit();
}
echo '<option value="">Choose a showtime</option>';
foreach ($shows as $show) {
    $time = $show["show_time"];
    $label = $time . " — " . $show["hall"] . " — ৳" . $show["price"] . " per ticket (" . $show["seats_left"] . " left)";
    echo '<option value="' . (int)$show["id"] . '">' . htmlspecialchars($label, ENT_QUOTES, "UTF-8") . '</option>';
}
?>
