<?php

// Load the login check, database and category icon helper.
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/db.php";
require_once __DIR__ . "/category_icons.php";

// Create a security code to protect the Reserve forms.
if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

// Load category names for both the shortcuts and dropdown.
$sql = "select * from Categories order by CategoryDescription";
$categories = $conn->query($sql)->fetch_all(MYSQLI_ASSOC);

// Read the title, author and category filters from the URL.
$title = trim($_GET["title"] ?? "");
$author = trim($_GET["author"] ?? "");
$categoryID = $_GET["category"] ?? "";

// Show at most five books per page and start at page one.
$booksPerPage = 5;
$page = max(1, (int) ($_GET["page"] ?? 1));

// Count books matching all filters so we can calculate the page count.
// Percent signs allow the text to match any part of a title or author.
$titleSearch = "%" . $title . "%";
$authorSearch = "%" . $author . "%";

$countSql = "select count(*) as TotalBooks
             from Books
             inner join Categories
             on Books.CategoryID = Categories.CategoryID
             where BookTitle like ?
             and Author like ?
             and (? = '' or Books.CategoryID = ?)";

$countStmt = $conn->prepare($countSql);

$countStmt->bind_param(
    "ssss",
    $titleSearch,
    $authorSearch,
    $categoryID,
    $categoryID
);

$countStmt->execute();

$totalBooks = $countStmt->get_result()
                       ->fetch_assoc()["TotalBooks"];

$countStmt->close();

$totalPages = (int) ceil($totalBooks / $booksPerPage);

// Keep the requested page within the available results.
$page = min($page, max(1, $totalPages));

$offset = ($page - 1) * $booksPerPage;

// Load this page of matching books, including their category names.
$sql = "select Books.*, Categories.CategoryDescription
        from Books
        inner join Categories
        on Books.CategoryID = Categories.CategoryID
        where BookTitle like ?
        and Author like ?
        and (? = '' or Books.CategoryID = ?)
        order by BookTitle, ISBN
        limit ? offset ?";

$stmt = $conn->prepare($sql);

$stmt->bind_param(
    "ssssii",
    $titleSearch,
    $authorSearch,
    $categoryID,
    $categoryID,
    $booksPerPage,
    $offset
);

$stmt->execute();

$books = $stmt->get_result();

// Escape database values and filters before displaying them as HTML.
/**
 * @param mixed $value
 * @return string
 */
function catalogueEscape($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, "UTF-8");
}

// Build links that keep the selected search filters in the URL.
/**
 * @param array $parameters
 * @return string
 */
function catalogueUrl($parameters) {
    return "search.php?" . http_build_query($parameters);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Search Books · The Library</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body class="library-home catalogue-page">
    <header class="library-header">
        <?php require __DIR__ . '/partials/language-selector.php'; ?>
        <nav class="nav-group nav-left" aria-label="Library">
            <a href="search.php" aria-current="page">Books</a>
            <a href="#book-filters">Search</a>
        </nav>
        <div class="wordmark"><a href="index.php" aria-label="The Library home">LIBRARY</a></div>
        <nav class="nav-group nav-right" aria-label="Account">
            <a href="my_reservations.php">My reservations</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="catalogue-main">
        <section class="catalogue-intro" aria-labelledby="catalogue-heading">
            <div class="catalogue-heading">
                <p class="eyebrow">The collection</p>
                <h1 id="catalogue-heading">Search books<span>.</span></h1>
                <p>Find your next chapter here.</p>
            </div>
            <nav class="category-strip" aria-label="Browse by category" tabindex="0">
                <?php foreach ($categories as $category):
                    $selected = (string) $categoryID === (string) $category["CategoryID"];
                    $categoryUrl = catalogueUrl(["title" => $title, "author" => $author, "category" => $category["CategoryID"]]);
                ?>
                <a class="category-tile<?php echo $selected ? ' is-selected' : ''; ?>" href="<?php echo catalogueEscape($categoryUrl); ?>" <?php echo $selected ? 'aria-current="true"' : ''; ?>>
                    <span class="category-symbol"><?php echo categoryIcon($category["CategoryDescription"]); ?></span>
                    <span><?php echo catalogueEscape($category["CategoryDescription"]); ?></span>
                </a>
                <?php endforeach; ?>
            </nav>
        </section>

        <section class="catalogue-filters" id="book-filters" aria-labelledby="filters-heading">
            <div class="filters-heading"><h2 id="filters-heading">Find a book</h2><a href="search.php">Clear filters</a></div>
            <form method="GET" action="search.php" class="filter-form">
                <div class="filter-field">
                    <label for="book-title">Book title</label>
                    <input id="book-title" type="search" name="title" placeholder="Search by title" value="<?php echo catalogueEscape($title); ?>">
                </div>
                <div class="filter-field">
                    <label for="book-author">Author</label>
                    <input id="book-author" type="search" name="author" placeholder="Search by author" value="<?php echo catalogueEscape($author); ?>">
                </div>
                <div class="filter-field">
                    <label for="book-category">Category</label>
                    <select id="book-category" name="category">
                        <option value="">All categories</option>
                        <?php foreach ($categories as $category): ?>
                        <option value="<?php echo catalogueEscape($category['CategoryID']); ?>" <?php echo (string) $categoryID === (string) $category['CategoryID'] ? 'selected' : ''; ?>><?php echo catalogueEscape($category['CategoryDescription']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <button class="catalogue-button" type="submit">Search books</button>
            </form>
        </section>

        <section class="catalogue-results" aria-labelledby="results-heading">
            <div class="results-heading">
                <h2 id="results-heading"><?php echo ($title !== '' || $author !== '' || $categoryID !== '') ? 'Search results' : 'On the shelves'; ?></h2>
                <p><?php echo (int) $totalBooks; ?> <?php echo (int) $totalBooks === 1 ? 'book' : 'books'; ?> found</p>
            </div>
            <?php if ($books->num_rows > 0): ?>
            <div class="book-grid">
                <?php while ($book = $books->fetch_assoc()): $available = $book['Reserved'] === 'N'; ?>
                <article class="catalogue-book">
                    <div class="book-art" aria-hidden="true">
                        <div class="catalogue-cover">
                            <span class="cover-category"><?php echo catalogueEscape($book['CategoryDescription']); ?></span>
                            <span class="cover-title"><?php echo catalogueEscape($book['BookTitle']); ?></span>
                            <span class="cover-rule"></span>
                            <span class="cover-author"><?php echo catalogueEscape($book['Author']); ?></span>
                        </div>
                    </div>
                    <div class="book-information">
                        <p class="book-category"><?php echo catalogueEscape($book['CategoryDescription']); ?></p>
                        <h3><?php echo catalogueEscape($book['BookTitle']); ?></h3>
                        <p class="book-author"><?php echo catalogueEscape($book['Author']); ?></p>
                        <details class="book-details">
                            <summary>Edition &amp; ISBN</summary>
                            <dl>
                                <div><dt>Edition</dt><dd><?php echo catalogueEscape($book['Edition'] ?? '—'); ?></dd></div>
                                <div><dt>Year</dt><dd><?php echo catalogueEscape($book['Year'] ?? '—'); ?></dd></div>
                                <div><dt>ISBN</dt><dd><?php echo catalogueEscape($book['ISBN']); ?></dd></div>
                            </dl>
                        </details>
                    </div>
                    <div class="book-reservation">
                        <p class="book-status<?php echo $available ? '' : ' is-reserved'; ?>"><?php echo $available ? 'Available' : 'Reserved'; ?></p>
                        <?php if ($available): ?>
                        <form method="POST" action="reserve.php">
                            <input type="hidden" name="isbn" value="<?php echo catalogueEscape($book['ISBN']); ?>">
                            <input type="hidden" name="csrf_token" value="<?php echo catalogueEscape($_SESSION['csrf_token']); ?>">
                            <button class="catalogue-button" type="submit" aria-label="Reserve <?php echo catalogueEscape($book['BookTitle']); ?>">Reserve</button>
                        </form>
                        <?php else: ?>
                        <button class="catalogue-button" type="button" disabled>Unavailable</button>
                        <?php endif; ?>
                    </div>
                </article>
                <?php endwhile; ?>
            </div>
            <?php else: ?>
            <div class="catalogue-empty">
                <h3>No books found.</h3>
                <p>Try a different title, author, or category.</p>
                <a class="catalogue-button" href="search.php">Browse all books</a>
            </div>
            <?php endif; ?>

            <?php if ($totalPages > 1): ?>
            <div class="catalogue-pagination">
                <p>Showing <?php echo $offset + 1; ?>–<?php echo min($offset + $booksPerPage, $totalBooks); ?> of <?php echo (int) $totalBooks; ?> books</p>
                <nav aria-label="Results pages">
                    <?php for ($i = 1; $i <= $totalPages; $i++):
                        $url = catalogueUrl(["title" => $title, "author" => $author, "category" => $categoryID, "page" => $i]);
                    ?>
                    <a href="<?php echo catalogueEscape($url); ?>" aria-label="Page <?php echo $i; ?>" <?php echo $i === $page ? 'aria-current="page"' : ''; ?>><?php echo $i; ?></a>
                    <?php endfor; ?>
                </nav>
                <p>Page <?php echo $page; ?> of <?php echo $totalPages; ?></p>
            </div>
            <?php endif; ?>
        </section>
    </main>

    <footer class="library-footer">
        <p>Welcome, <?php echo catalogueEscape($_SESSION['username']); ?>.</p>
        <p>A new chapter awaits.</p>
        <a href="my_reservations.php">My reservations</a>
    </footer>
</body>
</html>
