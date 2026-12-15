<?php
include "../../Controller/AuthGuard.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Design.css">
    <title>CineBook - Home</title>
</head>
<body>
    <div class="box">
        <div class="logo">CineBook</div>
        <h1>Hello, <?php echo htmlspecialchars($_SESSION["customer_name"]); ?></h1>
        <p class="sub">You are logged in as <b><?php echo htmlspecialchars($_SESSION["customer_username"]); ?></b>.</p>
        <a class="btn" href="../../Controller/LogoutController.php">Log out</a>
    </div>
</body>
</html>
