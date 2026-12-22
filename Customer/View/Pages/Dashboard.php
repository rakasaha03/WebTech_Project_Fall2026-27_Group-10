<?php
require_once __DIR__ . "/../../Model/db.php";
session_start();

if(empty($_SESSION["customer_loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }

$UserName = $_SESSION["customer_username"] ?? "";

// Read the details saved at registration from the database.
$db = new Database();
$Profile = $db->getProfile($UserName);
if(!$Profile)
    {
        // The account no longer exists, so end the session.
        unset($_SESSION["customer_loged_in"], $_SESSION["customer_username"]);
        header("Location: Login.php");
        exit();
    }
$Bookings = $db->getBookings((int)$Profile["id"], $Profile["email"]);

function e($value)
{
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Dashboard | CineBook</title>
        <link rel="stylesheet" href="../Design/Style.css">
    </head>
    <body>
        <header><a class="brand" href="Login.php">Cine<span>Book</span></a><span>Customer Portal</span></header>
        <nav>
            <a href="Login.php">Customer Login</a>
            <a href="Registration.php">Customer Registration</a>
            <a href="Dashboard.php">Dashboard</a>
            <a href="Movies.php">Movies</a>
            <a href="Logout.php">Log Out</a>
        </nav>
        <main>
            <h1>Welcome, <?php echo e($Profile["name"]); ?>!</h1>
            <p class="muted">Here are the details saved with your CineBook account.</p>
            <a class="button" href="Movies.php">Browse Movies</a>

            <section class="section">
                <h2>My Profile</h2>
                <dl class="profile">
                    <dt>Full Name</dt>   <dd><?php echo e($Profile["name"]); ?></dd>
                    <dt>Username</dt>    <dd><?php echo e($Profile["username"]); ?></dd>
                    <dt>Email</dt>       <dd><?php echo e($Profile["email"]); ?></dd>
                    <dt>Phone</dt>       <dd><?php echo e($Profile["phone"]); ?></dd>
                    <dt>Member Since</dt><dd><?php echo e(date("d M Y", strtotime($Profile["created_at"]))); ?></dd>
                </dl>
            </section>

            <section class="section">
                <h2>My Bookings</h2>
                <?php if(empty($Bookings)) { ?>
                    <p class="muted">You have no bookings yet.</p>
                <?php } else { ?>
                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr><th>#</th><th>Movie</th><th>Date</th><th>Time</th><th>Hall</th><th>Seats</th><th>Amount</th><th>Payment</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach($Bookings as $Booking) { ?>
                            <tr>
                                <td><?php echo e($Booking["id"]); ?></td>
                                <td><?php echo e($Booking["title"]); ?></td>
                                <td><?php echo e(date("d M Y", strtotime($Booking["show_date"]))); ?></td>
                                <td><?php echo e(date("h:i A", strtotime($Booking["show_time"]))); ?></td>
                                <td><?php echo e($Booking["hall"]); ?></td>
                                <td><?php echo e($Booking["seats"]); ?></td>
                                <td>৳<?php echo e($Booking["total_amount"]); ?></td>
                                <td><?php echo e($Booking["payment_status"]); ?></td>
                                <td><?php echo e($Booking["booking_status"]); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } ?>
            </section>
        </main>
        <footer>CineBook · Cinema Booking System</footer>
    </body>
</html>
