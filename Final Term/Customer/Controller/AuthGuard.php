<?php
// Include at the top of every customer-only page
if (session_status() === PHP_SESSION_NONE) {
    session_name("CINEBOOK_CUSTOMER");
    session_start();
}

if (!isset($_SESSION["customer_logged_in"]) || $_SESSION["customer_logged_in"] !== true) {
    header("Location: Login.php");
    exit();
}
?>
