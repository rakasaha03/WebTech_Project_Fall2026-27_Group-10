<?php
require_once __DIR__ . "/../../Model/db.php";
session_start();

if(empty($_SESSION["admin_loged_in"]))
    {
        header("Location: Login.php");
        exit();
    }

$UserName = $_SESSION["admin_username"] ?? "";

// Read the admin's saved details and the shared data from the database.
$db = new Database();
$Profile = $db->getProfile($UserName);
if(!$Profile)
    {
        // The account no longer exists, so end the session.
        unset($_SESSION["admin_loged_in"], $_SESSION["admin_username"]);
        header("Location: Login.php");
        exit();
    }
$Counts = $db->getCounts();
$Customers = $db->getCustomers();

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
        <link rel="stylesheet" href="../Design/admin.css">
    </head>
    <body>
        <header><a class="brand" href="../../index.html">Cine<span>Book</span></a><span>Admin Portal</span></header>
        <nav>
            <a href="../../index.html">Home</a>
            <a href="Login.php">Admin Login</a>
            <a href="Registration.php">Admin Registration</a>
            <a href="Dashboard.php">Dashboard</a>
            <a href="ManageMovies.php">Movies</a>
            <a href="Logout.php">Log Out</a>
        </nav>
        <main>
            <h1>Admin Dashboard</h1>
            <p class="muted">Welcome to CineBook, <?php echo e($Profile["name"]); ?>.</p>

            <div class="tiles">
                <div class="tile"><h3>Movies</h3><p class="count"><?php echo $Counts["movies"]; ?></p><a class="button" href="ManageMovies.php">View Movies</a></div>
                <div class="tile"><h3>Shows</h3><p class="count"><?php echo $Counts["shows"]; ?></p></div>
                <div class="tile"><h3>Bookings</h3><p class="count"><?php echo $Counts["bookings"]; ?></p></div>
                <div class="tile"><h3>Customers</h3><p class="count"><?php echo $Counts["customers"]; ?></p></div>
                <div class="tile"><h3>Admins</h3><p class="count"><?php echo $Counts["admins"]; ?></p></div>
            </div>

            <section class="section">
                <h2>My Profile</h2>
                <dl class="profile">
                    <dt>Full Name</dt>   <dd><?php echo e($Profile["name"]); ?></dd>
                    <dt>Admin ID</dt>    <dd><?php echo e($Profile["username"]); ?></dd>
                    <dt>Email</dt>       <dd><?php echo e($Profile["email"]); ?></dd>
                    <dt>Phone</dt>       <dd><?php echo e($Profile["phone"]); ?></dd>
                    <dt>Member Since</dt><dd><?php echo e(date("d M Y", strtotime($Profile["created_at"]))); ?></dd>
                </dl>
            </section>

            <section class="section">
                <h2>Registered Customers</h2>
                <?php if(empty($Customers)) { ?>
                    <p class="muted">No customers have registered yet.</p>
                <?php } else { ?>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>#</th><th>Name</th><th>Username</th><th>Email</th><th>Phone</th><th>Registered</th></tr></thead>
                        <tbody>
                            <?php foreach($Customers as $Customer) { ?>
                            <tr>
                                <td><?php echo e($Customer["id"]); ?></td>
                                <td><?php echo e($Customer["name"]); ?></td>
                                <td><?php echo e($Customer["username"]); ?></td>
                                <td><?php echo e($Customer["email"]); ?></td>
                                <td><?php echo e($Customer["phone"]); ?></td>
                                <td><?php echo e(date("d M Y", strtotime($Customer["created_at"]))); ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
                <?php } ?>
            </section>
        </main>
        <footer>CineBook · Cinema Booking System</footer>
        <script src="../JS/admin.js"></script>
    </body>
</html>
