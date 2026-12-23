<?php
include __DIR__ . "/../../Controller/MovieController.php";

// Prints one movie card; $i picks a placeholder colour when there is no poster.
function movieCard($Movie, $i)
{
    $Title = htmlspecialchars($Movie["title"]);
    $Poster = posterFile($Movie["image"]);
    echo '<article class="movie-card">';
    if($Poster !== "")
        {
            echo '<img class="poster-img" src="../Images/' . rawurlencode($Poster) . '" alt="' . $Title . ' poster">';
        }
    else
        {
            echo '<div class="poster p' . ($i % 6 + 1) . '">' . $Title . '</div>';
        }
    echo '<div class="movie-info">';
    echo '<h3>' . $Title . '</h3>';
    if (!empty($Movie["genre"])) {
        echo '<p>' . htmlspecialchars($Movie["genre"]) . '</p>';
    }
    if (!empty($Movie["duration"])) {
        echo '<p>Duration: ' . htmlspecialchars($Movie["duration"]) . '</p>';
    }
    echo '</div></article>';
}
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Movies | CineBook</title>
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
            <h1>Now Showing</h1>
            <p class="muted">Movies playing at CineBook right now.</p>
            <?php if(empty($NowShowing)) { ?>
                <p class="muted">No movies are showing at the moment.</p>
            <?php } else { ?>
            <div class="movie-grid">
                <?php foreach($NowShowing as $i => $Movie) { movieCard($Movie, $i); } ?>
            </div>
            <?php } ?>

            <?php if(!empty($ComingSoon)) { ?>
            <h1 style="margin-top:40px">Coming Soon</h1>
            <p class="muted">Movies arriving at CineBook soon.</p>
            <div class="movie-grid">
                <?php foreach($ComingSoon as $i => $Movie) { movieCard($Movie, $i + 3); } ?>
            </div>
            <?php } ?>
        </main>
        <footer>CineBook · Cinema Booking System</footer>
    </body>
</html>
