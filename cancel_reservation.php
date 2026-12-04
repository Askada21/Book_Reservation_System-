
<?php

// Only logged-in readers can cancel their reservations.
require_once __DIR__ . "/auth.php";
require_once __DIR__ . "/db.php";

// Accept cancellation requests submitted through a POST form.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: my_reservations.php");
    exit();
}

// Check that the form token matches this reader’s session.
if (
    !isset($_POST["csrf_token"], $_SESSION["csrf_token"]) ||
    !is_string($_POST["csrf_token"]) ||
    !hash_equals($_SESSION["csrf_token"], $_POST["csrf_token"])
) {
    exit("Invalid security token.");
}

// Read the book ISBN and use the logged-in username.
$isbn = $_POST["isbn"] ?? "";
$username = $_SESSION["username"];

if (!is_string($isbn) || trim($isbn) === "") {
    exit("Invalid book ISBN.");
}

// Make database errors throw exceptions for the error handler.
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

// Remove the reservation and update the book together.
$conn->begin_transaction();

$success = false;

try {

    // Lock this book until the cancellation is complete.
    $sql = "select Reserved from Books
            where ISBN = ?
            for update";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $isbn);
    $stmt->execute();

    $book = $stmt->get_result()->fetch_assoc();

    $stmt->close();

    if (!$book) {
        throw new RuntimeException("Book not found.", 1001);
    }

    // Delete only a reservation belonging to the logged-in reader.
    $sql = "delete from Reservations
            where ISBN = ?
            and Username = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $isbn, $username);
    $stmt->execute();

    $deletedRows = $stmt->affected_rows;

    $stmt->close();

    // Stop if no reservation owned by this reader was removed.
    if ($deletedRows !== 1) {
        throw new RuntimeException("Reservation not found or access denied.", 1002);
    }

    // Allow other readers to reserve the book again.
    $sql = "update Books
            set Reserved = 'N'
            where ISBN = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $isbn);
    $stmt->execute();
    $stmt->close();

    // Commit the cancellation and the updated book status.
    $conn->commit();
    $success = true;

    $message = "Reservation cancelled successfully!";

} catch (Exception $e) {

    // Undo the changes if any cancellation step fails.
    $conn->rollback();

    if (in_array($e->getCode(), [1001, 1002], true)) {
        $message = $e->getMessage();
    } else {
        error_log($e->getMessage());
        $message = "Unable to cancel the reservation.";
    }

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Cancel Reservation</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="css/style.css?v=<?php echo filemtime(__DIR__ . '/css/style.css'); ?>">
</head>

<body class="library-home catalogue-page result-page">
    <header class="library-header">
        <?php require __DIR__ . '/partials/language-selector.php'; ?>
        <nav class="nav-group nav-left" aria-label="Library">
            <a href="search.php">Books</a>
            <a href="search.php#book-filters">Search</a>
        </nav>
        <div class="wordmark"><a href="index.php" aria-label="The Library home">LIBRARY</a></div>
        <nav class="nav-group nav-right" aria-label="Account">
            <a href="my_reservations.php">My reservations</a>
            <a href="logout.php">Logout</a>
        </nav>
    </header>

    <main class="catalogue-main result-main">
        <section class="result-panel catalogue-heading" aria-labelledby="result-heading">
            <p class="eyebrow">Your library reservation</p>
            <h1 id="result-heading"><?php echo $success ? 'Reservation cancelled' : 'Unable to cancel'; ?><span>.</span></h1>
            <p class="result-message" role="<?php echo $success ? 'status' : 'alert'; ?>"><?php echo htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?></p>
            <div class="result-actions">
                <a class="catalogue-button" href="my_reservations.php">My reservations</a>
                <a class="result-secondary" href="search.php">Back to search</a>
            </div>
        </section>
    </main>

    <footer class="library-footer">
        <p>Welcome, <?php echo htmlspecialchars($username, ENT_QUOTES, 'UTF-8'); ?>.</p>
        <p>A new chapter awaits.</p>
        <a href="search.php">Explore the catalogue</a>
    </footer>
</body>

</html>
