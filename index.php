<?php
// Require a logged-in reader and load the database connection.
require_once "auth.php";
require_once "db.php";

// Escape the username before displaying it in the page.
$username = htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8");
// Load the books used to build the home page bookshelf.
$books = $conn->query("SELECT BookTitle, Author FROM Books ORDER BY BookTitle LIMIT 15")->fetch_all(MYSQLI_ASSOC);
$featured = null;
if ($books) {
    // Feature Da Vinci Code when present, otherwise use the first book.
    $featuredIndex = 0;
    foreach ($books as $index => $book) {
        if (strcasecmp($book["BookTitle"], "Da Vinci Code") === 0) {
            $featuredIndex = $index;
            break;
        }
    }
    $featured = $books[$featuredIndex];
    // Remove the featured book so it does not also appear as a spine.
    array_splice($books, $featuredIndex, 1);
}
// Divide the remaining books between the two sides of the shelf.
$leftBooks = array_slice($books, 0, (int) floor(count($books) / 2));
$rightBooks = array_slice($books, count($leftBooks));

// Build a catalogue link that searches for this book title.
function bookLink($book) {
    return "search.php?" . http_build_query(["title" => $book["BookTitle"]]);
}

// Display each book as a clickable spine with its title and author.
function renderSpines($books) {
    foreach ($books as $book) {
        $title = htmlspecialchars($book["BookTitle"], ENT_QUOTES, "UTF-8");
        $author = htmlspecialchars($book["Author"], ENT_QUOTES, "UTF-8");
        $url = htmlspecialchars(bookLink($book), ENT_QUOTES, "UTF-8");
        echo '<a class="book-spine" href="' . $url . '" aria-label="Find ' . $title . ' by ' . $author . '">';
        echo '<span class="spine-title">' . $title . '</span><span class="spine-author">' . $author . '</span></a>';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Your next chapter starts here. Discover books and manage your library reservations.">
    <title>The Library · Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="library-home home-page">
    <header class="library-header">
        <?php require __DIR__ . '/partials/language-selector.php'; ?>
        <nav class="nav-group nav-left" aria-label="Library">
            <a href="search.php">Books</a>
            <a href="#home-title">Search</a>
        </nav>
        <h1 class="wordmark"><a href="index.php" aria-label="The Library home">LIBRARY</a></h1>
        <nav class="nav-group nav-right" aria-label="Account">
            <a href="my_reservations.php">My reservations</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="library-main">
        <form class="home-search" action="search.php" method="get" role="search">
            <label for="home-title">Find a book</label>
            <div class="home-search-controls filter-field">
                <input type="search" id="home-title" name="title" placeholder="Enter a book title">
                <button class="catalogue-button" type="submit">Search books</button>
            </div>
            <a href="search.php#book-filters">Search by author or category</a>
        </form>
        <?php if ($featured): ?>
        <section class="bookshelf" aria-label="Discover books. Select a spine or cover to find a book.">
            <div class="spine-group"><?php renderSpines($leftBooks); ?></div>
            <a class="featured-book" href="<?php echo htmlspecialchars(bookLink($featured), ENT_QUOTES, 'UTF-8'); ?>" aria-label="Find <?php echo htmlspecialchars($featured['BookTitle'], ENT_QUOTES, 'UTF-8'); ?>">
                <span class="featured-author"><?php echo htmlspecialchars($featured["Author"], ENT_QUOTES, "UTF-8"); ?></span>
                <h2><?php echo htmlspecialchars($featured["BookTitle"], ENT_QUOTES, "UTF-8"); ?></h2>
                <svg class="cover-ornament" viewBox="0 0 160 60" fill="none" aria-hidden="true"><path d="M80 27C57 27 21 29 21 21C21 9 32 12 30 26M80 27C103 27 139 29 139 21C139 9 128 12 130 26M34 27C55 27 96 35 86 47C77 60 62 43 80 35C88 31 109 27 126 27"/></svg>
                <span class="cover-action">Discover this book</span>
            </a>
            <div class="spine-group"><?php renderSpines($rightBooks); ?></div>
        </section>
        <?php else: ?>
        <section class="empty-shelf">
            <h2>Your next chapter starts here.</h2>
            <p>The shelves are waiting for new books.</p>
            <a href="search.php">Explore the catalogue</a>
        </section>
        <?php endif; ?>
    </main>

    <footer class="library-footer">
        <p>Welcome, <?php echo $username; ?>.</p>
        <p>A new chapter awaits.</p>
        <a href="search.php">Explore the catalogue</a>
    </footer>
</body>
</html>
