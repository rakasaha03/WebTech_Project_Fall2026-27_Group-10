<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

if (empty($_SESSION["customer_loged_in"])) {
    header("Location: Login.php");
    exit();
}

$db = new Database();
$customer = $db->getProfile($_SESSION["customer_username"] ?? "");
if (!$customer) {
    unset($_SESSION["customer_loged_in"], $_SESSION["customer_username"]);
    header("Location: Login.php");
    exit();
}

$BookingMessage = "";
$BookingSuccess = false;
$BookingId = 0;
$BookingTotal = 0;
$SelectedMovie = (int)($_POST["movie_id"] ?? 0);
$ShowDate = $_POST["show_date"] ?? date("Y-m-d");
$ShowId = (int)($_POST["show_id"] ?? 0);
$TicketCount = (int)($_POST["ticket_count"] ?? 1);

if (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") {
    if ($SelectedMovie < 1 || $ShowId < 1 || $ShowDate === "" || $TicketCount < 1 || $TicketCount > 20) {
        $BookingMessage = "Please complete all fields. You can book between 1 and 20 tickets.";
    } else {
        $validMovie = $db->getMovieById($SelectedMovie);
        $validShows = $db->getAvailableShows($SelectedMovie, $ShowDate);
        $validShow = false;
        foreach ($validShows as $show) {
            if ((int)$show["id"] === $ShowId) {
                $validShow = true;
            }
        }
        if (!$validMovie || !$validShow) {
            $BookingMessage = "Please select a valid movie, date and showtime.";
        } else {
            $result = $db->createBooking($customer, $ShowId, $TicketCount);
            if ($result["success"]) {
                $BookingSuccess = true;
                $BookingId = $result["booking_id"];
                $BookingTotal = $result["total"];
            } else {
                $BookingMessage = $result["message"];
            }
        }
    }
}
$MoviesForBooking = $db->getMovies("now_showing");
?>
