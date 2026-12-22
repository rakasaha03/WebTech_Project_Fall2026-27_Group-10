<?php
include __DIR__ . "/../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Customer Login | CineBook</title>
        <link rel="stylesheet" href="../Design/Style.css">
    </head>
    <body>
        <header><a class="brand" href="Login.php">Cine<span>Book</span></a><span>Customer Portal</span></header>
        <nav>
            <a href="Login.php">Customer Login</a>
            <a href="Registration.php">Customer Registration</a>
            <a href="Dashboard.php">Dashboard</a>
            <a href="Movies.php">Movies</a>
        </nav>
        <main>
            <section class="panel">
                <h1>Customer Login</h1>
                <p class="muted">Sign in to your CineBook account.</p>
                <form method="post" action="">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>" placeholder="Enter Username">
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
    </body>
</html>
