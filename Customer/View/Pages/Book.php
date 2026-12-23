<?php
include __DIR__ . "/../../Controller/BookingController.php";
function bookEscape($value) { return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8"); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Tickets | CineBook</title>
    <link rel="stylesheet" href="../Design/Style.css">
</head>
<body class="booking-page">
    <header><a class="brand" href="Movies.php">Cine<span>Book</span></a><span>Customer Portal</span></header>
    <nav>
        <a href="Movies.php">Movies</a>
        <a href="Book.php">Book Tickets</a>
        <a href="MyBookings.php">My Bookings</a>
        <a href="Logout.php">Log Out</a>
    </nav>
    <main>
        <section class="booking-panel">
            <?php if ($BookingSuccess) { ?>
                <div class="booking-success">
                    <h1>Booking Confirmed!</h1>
                    <p>Your ticket booking has been saved successfully.</p>
                    <div class="booking-summary">
                        <p><strong>Booking ID:</strong> #<?php echo (int)$BookingId; ?></p>
                        <p><strong>Total amount:</strong> ৳<?php echo (int)$BookingTotal; ?></p>
                        <p><strong>Payment status:</strong> Pending</p>
                    </div>
                    <a class="booking-button" href="MyBookings.php">View My Bookings</a>
                    <a class="booking-secondary" href="Book.php">Book Another Ticket</a>
                </div>
            <?php } else { ?>
                <h1>Book Your Tickets</h1>
                <p class="booking-intro">Choose your movie and showtime. No seat selection is required.</p>
                <form method="post" action="Book.php" id="bookingForm">
                    <label for="movie_id">Select Movie</label>
                    <select id="movie_id" name="movie_id" onchange="loadShowtimes()" required>
                        <option value="">Choose a movie</option>
                        <?php foreach ($MoviesForBooking as $movie) { ?>
                            <option value="<?php echo (int)$movie["id"]; ?>" <?php echo $SelectedMovie === (int)$movie["id"] ? "selected" : ""; ?>>
                                <?php echo bookEscape($movie["title"]); ?>
                            </option>
                        <?php } ?>
                    </select>

                    <label for="show_date">Show Date</label>
                    <input type="date" id="show_date" name="show_date" min="<?php echo date("Y-m-d"); ?>" value="<?php echo bookEscape($ShowDate); ?>" onchange="loadShowtimes()" required>

                    <label for="show_id">Showtime</label>
                    <input type="hidden" id="selectedShow" value="<?php echo (int)$ShowId; ?>">
                    <input type="hidden" id="isPostback" value="<?php echo (($_SERVER["REQUEST_METHOD"] ?? "") === "POST") ? "yes" : "no"; ?>">
                    <select id="show_id" name="show_id" required>
                        <option value="">Choose a movie and date first</option>
                    </select>
                    <?php if (empty($MoviesForBooking)) { ?>
                        <p class="booking-error">No movies are available for booking. Please check the movies table in your cinebook database.</p>
                    <?php } ?>

                    <label for="ticket_count">Number of Tickets</label>
                    <?php if ($TicketCount < 1) { $TicketCount = 1; } if ($TicketCount > 20) { $TicketCount = 20; } ?>
                    <input type="number" id="ticket_count" name="ticket_count" min="1" max="20" value="<?php echo $TicketCount; ?>" required>

                    <?php if ($BookingMessage !== "") { ?>
                        <p class="booking-error"><?php echo bookEscape($BookingMessage); ?></p>
                    <?php } ?>
                    <button class="booking-button" type="submit">Continue</button>
                </form>
            <?php } ?>
        </section>
    </main>
    <footer>CineBook · Cinema Booking System</footer>
    <script src="../JS/booking.js"></script>
</body>
</html>
