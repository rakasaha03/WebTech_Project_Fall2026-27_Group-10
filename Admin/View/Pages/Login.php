<?php
include __DIR__ . "/../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Login | CineBook</title>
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
        </nav>
        <main>
            <section class="panel">
                <h1>Admin Login</h1>
                <p class="muted">Sign in to manage the CineBook website.</p>
                <form method="post" action="">
                    <label for="username">Admin ID</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>" placeholder="Enter Admin ID">
                    <span class="error">
                        <?php echo $UserNameError; ?>
                    </span>

                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password">
                    <span class="error">
                        <?php echo $PasswordError; ?>
                    </span>

                    <p>
                        <input type="checkbox" name="remember" id="remember" style="width:auto"
                        <?php if($Remember) echo "checked"; ?>> Remember Me
                    </p>

                    <button type="submit">Login</button>
                    <div id="message" class="message error"><?php echo $Message; ?></div>
                </form>
                <p>Don't have an account? <a href="Registration.php">Register</a></p>
            </section>
        </main>
        <footer>CineBook · Cinema Booking System</footer>
        <script src="../JS/admin.js"></script>
    </body>
</html>
