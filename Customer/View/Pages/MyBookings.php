<?php
require_once __DIR__ . "/../../Model/db.php";
session_start();
if (empty($_SESSION["customer_loged_in"])) { header("Location: Login.php"); exit(); }
$db = new Database();
$profile = $db->getProfile($_SESSION["customer_username"] ?? "");
if (!$profile) { header("Location: Login.php"); exit(); }
$bookings = $db->getBookings((int)$profile["id"], $profile["email"]);
function bookingEscape($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="en">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Bookings | CineBook</title><link rel="stylesheet" href="../Design/Style.css"></head>
<body>
<header><a class="brand" href="Movies.php">Cine<span>Book</span></a><span>Customer Portal</span></header>
<nav>
            <a href="Movies.php">Movies</a>
            <a href="Book.php">Book Tickets</a>
            <a href="MyBookings.php">My Bookings</a>
            <a href="Logout.php">Log Out</a>
        </nav>
<main>
<h1>My Bookings</h1><p class="muted">Your CineBook ticket booking history.</p>
<section class="section">
<?php if (!$bookings) { ?><p class="muted">No bookings were found for this customer account yet. After a successful booking, it will appear here.</p><a class="booking-button" href="Book.php">Book Tickets</a><?php } else { ?>
<div class="table-wrap"><table><thead><tr><th>Booking ID</th><th>Movie</th><th>Date</th><th>Time</th><th>Hall</th><th>Tickets</th><th>Total</th><th>Payment</th><th>Status</th></tr></thead><tbody>
<?php foreach ($bookings as $b) { ?><tr>
<td>#<?php echo (int)$b["id"]; ?></td><td><?php echo bookingEscape($b["title"]); ?></td>
<td><?php echo bookingEscape($b["show_date"]); ?></td>
<td><?php echo bookingEscape($b["show_time"]); ?></td>
<td><?php echo bookingEscape($b["hall"]); ?></td><td><?php echo (int)$b["seats"]; ?></td>
<td>৳<?php echo (int)$b["total_amount"]; ?></td><td><?php echo bookingEscape($b["payment_status"]); ?></td><td><?php echo bookingEscape($b["booking_status"]); ?></td>
</tr><?php } ?></tbody></table></div>
<?php } ?>
</section>
</main><footer>CineBook · Cinema Booking System</footer></body></html>
