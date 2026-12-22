<?php
include __DIR__ . "/../../Controller/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Admin Registration | CineBook</title>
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
                <h1>Create Admin Account</h1>
                <p class="muted">Enter your details to request administrator access.</p>
                <!-- novalidate lets the PHP controller show its own error messages. -->
                <form method="post" action="" novalidate>
                    <div class="form-grid">
                        <div>
                            <label for="fullName">Full Name</label>
                            <input type="text" id="fullName" name="Name" value="<?php echo htmlspecialchars($Name); ?>" placeholder="Enter your full name">
                            <span class="error">
                                <?php echo $NameError; ?>
                            </span>
                        </div>
                        <div>
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" value="<?php echo htmlspecialchars($UserName); ?>" placeholder="Choose a username" oninput="checkUser()">
                            <span id="userresponse" class="error">
                                <?php echo $UserNameError; ?>
                            </span>
                        </div>
                        <div>
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="Email" value="<?php echo htmlspecialchars($Email); ?>" placeholder="Enter your email">
                            <span class="error">
                                <?php echo $EmailError; ?>
                            </span>
                        </div>
                        <div>
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="Phone" value="<?php echo htmlspecialchars($Phone); ?>" placeholder="Enter your phone number">
                            <span class="error">
                                <?php echo $PhoneError; ?>
                            </span>
                        </div>
                        <div>
                            <label for="password">Password</label>
                            <input type="password" id="password" name="password" placeholder="At least 8 characters">
                            <span class="error">
                                <?php echo $PasswordError; ?>
                            </span>
                        </div>
                        <div>
                            <label for="confirmPassword">Confirm Password</label>
                            <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Enter password again">
                            <span class="error">
                                <?php echo $ConfirmPasswordError; ?>
                            </span>
                        </div>
                    </div>



                    <div id="message" class="message error"><?php echo $RegistrationError; ?></div>
                    <button type="submit">Register</button>
                </form>
                <p>Already have an account? <a href="Login.php">Login</a></p>
            </section>
        </main>
        <footer>CineBook · Cinema Booking System</footer>
        <script src="../JS/admin.js"></script>
        <script src="../JS/checkUser.js"></script>
    </body>
</html>
