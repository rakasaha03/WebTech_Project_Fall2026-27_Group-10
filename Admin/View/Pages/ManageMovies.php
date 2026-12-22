<?php
include __DIR__ . "/../../Controller/MovieController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Movies | CineBook</title>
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
            <h1>Now Showing</h1>
            <p class="muted">Browse the movies listed at CineBook.</p>
            <div class="movie-grid">
                <?php foreach($Movies as $i => $Movie) { ?>
                <article class="movie-card">
                    <?php $Poster = basename($Movie["image"]); ?>
                    <?php if($Poster !== "" && is_file(__DIR__ . "/../Images/" . $Poster)) { ?>
                    <img class="poster-img" src="../Images/<?php echo rawurlencode($Poster); ?>" alt="<?php echo htmlspecialchars($Movie["title"]); ?> poster">
                    <?php } else { ?>
                    <!-- No poster file for this movie yet, so show a coloured placeholder. -->
                    <div class="poster p<?php echo $i % 6 + 1; ?>"><?php echo htmlspecialchars($Movie["title"]); ?></div>
                    <?php } ?>
                    <div class="movie-info">
                        <h3><?php echo htmlspecialchars($Movie["title"]); ?></h3>
                        <p><?php echo htmlspecialchars($Movie["genre"]); ?></p>
                        <p>Duration: <?php echo htmlspecialchars($Movie["duration"]); ?></p>
                    </div>
                </article>
                <?php } ?>
            </div>
        </main>
        <footer>CineBook · Cinema Booking System</footer>
        <script src="../JS/admin.js"></script>
    </body>
</html>
