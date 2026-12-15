<?php
include "../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Design/Design.css">
    <title>CineBook - Login</title>
</head>
<body>
    <div class="box">
        <div class="logo">CineBook</div>
        <h1>Welcome back</h1>
        <p class="sub">Log in to book your next movie.</p>

        <form method="post" action="">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>">
            <span class="error"><?php echo $UserNameError; ?></span>

            <label for="password">Password</label>
            <input type="password" id="password" name="password">
            <span class="error"><?php echo $PasswordError; ?></span>

            <div class="check">
                <input type="checkbox" name="remember" id="remember" <?php if ($Remember) echo "checked"; ?>>
                <label for="remember">Remember me</label>
            </div>

            <input type="submit" id="submit" value="Log In">
        </form>

        <p class="error center"><?php echo $Message; ?></p>
        <p class="center">New here? <a href="Registration.php">Create an account</a></p>
    </div>
</body>
</html>
