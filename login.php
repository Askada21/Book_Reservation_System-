<?php

// Start a session to remember the reader after login.
session_start();
require_once "db.php";

// Keep any login error here so it can be shown above the form.
$error = "";

// Check the details only when the login form is submitted.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Read the submitted username and password.
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    // Both fields must be filled in.
    if ($username == "" || $password == "") {
        $error = "Please enter username and password.";
    }
    else {
        // Find the saved password hash for this username.
        $stmt = $conn->prepare(
            "select Password from Users where Username = ?"
        );

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->bind_result($hashed_password);

        // Compare the entered password with the saved hash.
        if ($stmt->fetch() && password_verify($password, $hashed_password)) {
            // Give the login a fresh session ID and save the username.
            session_regenerate_id(true);
            $_SESSION["username"] = $username;

            $stmt->close();
            // Open the home page after successful login.
            header("Location: index.php");
            exit();
        }
        else {
            $error = "Invalid username or password.";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · The Library</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="js/account.js" defer></script>
</head>
<body class="library-home catalogue-page account-page">
    <header class="library-header">
        <?php require __DIR__ . '/partials/language-selector.php'; ?>
        <nav class="nav-group nav-left" aria-label="Library">
            <a href="search.php">Books</a>
            <a href="search.php#book-filters">Search</a>
        </nav>
        <div class="wordmark"><a href="index.php" aria-label="The Library home">LIBRARY</a></div>
        <nav class="nav-group nav-right" aria-label="Account">
            <a href="login.php" aria-current="page">Login</a>
            <a href="register.php" >Register</a>
        </nav>
    </header>
    <main class="account-main">
        <aside class="account-intro">
            <p class="eyebrow">A place for every reader</p>
            <h2>One more<br>chapter<span>.</span></h2>
            <p>Discover something new.<br>Make room for a favourite.</p>
            <div class="account-books" aria-hidden="true"><span>DISCOVER</span><span>READ</span><span>REPEAT</span></div>
        </aside>
        <section class="account-panel" aria-labelledby="account-heading">
            <div class="catalogue-heading"><p class="eyebrow">Your library account</p>
                <h1 id="account-heading">Welcome back<span>.</span></h1>
                <p>Enter your username and password to access your reservations.</p>
            </div>
            <?php if (($_GET['registered'] ?? '') === '1'): ?>
            <p class="account-notice" role="status">Your account is ready. Log in with the username and password you just created.</p>
            <?php endif; ?>
            <?php if ($error !== ""): ?>
            <div class="account-error" role="alert" tabindex="-1" data-server-error><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
            <?php endif; ?>
            <form class="account-form" action="login.php" method="post">
<div class="filter-field"><label for="account-username">Username</label><input id="account-username" name="username" type="text" required autocomplete="username" autocapitalize="none" spellcheck="false" value="<?php echo htmlspecialchars((string) ($_POST["username"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" ></div>
<div class="filter-field"><label for="account-password">Password</label><input id="account-password" name="password" type="password" required autocomplete="current-password" ></div>
<button class="catalogue-button account-submit" type="submit">Login</button>
</form>
            <p class="account-switch">New to the library? <a href="register.php">Create an account</a></p>
        </section>
    </main>
    <footer class="library-footer"><p>The Library</p><p>A new chapter awaits.</p><a href="register.php">Create an account</a></footer>
</body>
</html>
