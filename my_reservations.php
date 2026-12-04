<?php

// Require login and load the database connection.
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/db.php";

// Create a session token to check cancellation form submissions.
if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Use the logged-in username to find this reader’s reservations.
$username = $_SESSION["username"];

// Join reservation, book and category details for this reader only.
$sql = "select Books.ISBN,
               Books.BookTitle,
               Books.Author,
               Books.Edition,
               Books.Year,
               Categories.CategoryDescription,
               Reservations.ReservedDate
        from Reservations
        inner join Books
        on Reservations.ISBN = Books.ISBN
        inner join Categories
        on Books.CategoryID = Categories.CategoryID
        where Reservations.Username = ?
        order by Reservations.ReservedDate desc, Books.BookTitle";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();

$reservations = $stmt->get_result();
$stmt->close();

// Escape book and user details before displaying them as HTML.
function reservationEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Reservations · The Library</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="library-home catalogue-page reservations-page">
    <header class="library-header">
        <?php require __DIR__ . '/partials/language-selector.php'; ?>
        <nav class="nav-group nav-left" aria-label="Library">
            <a href="search.php">Books</a>
            <a href="search.php#book-filters">Search</a>
        </nav>
        <div class="wordmark"><a href="index.php" aria-label="The Library home">LIBRARY</a></div>
        <nav class="nav-group nav-right" aria-label="Account">
            <a href="my_reservations.php" aria-current="page">My reservations</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="catalogue-main reservations-main">
        <section class="reservations-intro" aria-labelledby="reservations-heading">
            <div class="catalogue-heading">
                <p class="eyebrow">Your personal shelf</p>
                <h1 id="reservations-heading">My reservations<span>.</span></h1>
                <p>Your next reads, all in one place.</p>
            </div>
            <a class="catalogue-button" href="search.php">Browse books</a>
        </section>
        <div class="reservations-summary">
            <p><strong><?php echo $reservations->num_rows; ?></strong> <?php echo $reservations->num_rows === 1 ? 'reservation' : 'reservations'; ?></p>
            <p>Reserved for <strong><?php echo reservationEscape($username); ?></strong></p>
        </div>

        <?php if ($reservations->num_rows > 0): ?>
        <section class="reservation-list" aria-label="Your reserved books">
            <?php while ($book = $reservations->fetch_assoc()): ?>
            <article class="reservation-row">
                <div class="reservation-cover" aria-hidden="true">
                    <span><?php echo reservationEscape($book['CategoryDescription']); ?></span>
                    <span class="reservation-cover-title"><?php echo reservationEscape($book['BookTitle']); ?></span>
                    <span><?php echo reservationEscape($book['Author']); ?></span>
                </div>
                <div class="reservation-information">
                    <p class="book-category"><?php echo reservationEscape($book['CategoryDescription']); ?></p>
                    <h2><?php echo reservationEscape($book['BookTitle']); ?></h2>
                    <p class="book-author"><?php echo reservationEscape($book['Author']); ?></p>
                    <dl class="reservation-metadata">
                        <div><dt>Edition</dt><dd><?php echo reservationEscape($book['Edition'] ?? '—'); ?></dd></div>
                        <div><dt>Year</dt><dd><?php echo reservationEscape($book['Year'] ?? '—'); ?></dd></div>
                        <div><dt>ISBN</dt><dd><?php echo reservationEscape($book['ISBN']); ?></dd></div>
                    </dl>
                </div>
                <div class="reservation-actions">
                    <p class="reservation-date">Reserved on <time datetime="<?php echo reservationEscape($book['ReservedDate']); ?>"><?php echo reservationEscape(date('j M Y', strtotime($book['ReservedDate']))); ?></time></p>
                    <form method="POST" action="cancel_reservation.php" onsubmit="return confirm('Cancel this reservation? The book will become available to other readers.');">
                        <input type="hidden" name="isbn" value="<?php echo reservationEscape($book['ISBN']); ?>">
                        <input type="hidden" name="csrf_token" value="<?php echo reservationEscape($_SESSION['csrf_token']); ?>">
                        <button class="catalogue-button cancel-button" type="submit" aria-label="Cancel reservation for <?php echo reservationEscape($book['BookTitle']); ?>">Cancel reservation</button>
                    </form>
                </div>
            </article>
            <?php endwhile; ?>
        </section>
        <?php else: ?>
        <section class="reservations-empty" aria-labelledby="empty-heading">
            <svg class="empty-shelf-icon" viewBox="0 0 140 110" fill="none" aria-hidden="true"><path d="M12 94h116"/><path d="M23 25h23v69H23zM51 13h25v81H51zM83 29l21-6 19 64-21 6z"/><path d="M29 36h11M29 82h11M58 25h11M58 82h11M91 39l10-3"/></svg>
            <p class="eyebrow">Room for a new story</p>
            <h2 id="empty-heading">Your shelf is waiting.</h2>
            <p>You haven’t reserved any books yet.<br>Explore the collection and reserve a book you’d love to read.</p>
            <a class="catalogue-button" href="search.php">Find your next book</a>
        </section>
        <?php endif; ?>
    </main>

    <footer class="library-footer">
        <p>Welcome, <?php echo reservationEscape($username); ?>.</p>
        <p>A new chapter awaits.</p>
        <a href="search.php">Explore the catalogue</a>
    </footer>
</body>
</html>
