<?php
// Connect to the database so a new reader account can be saved.
require_once "db.php";

// Store validation errors for display beside the form.
$error = "";

// Process registration only after the form is submitted.
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Read the form values and trim spaces from text fields.
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $confirm_password = $_POST["confirm_password"] ?? "";
    $firstname = trim($_POST["firstname"] ?? "");
    $surname = trim($_POST["surname"] ?? "");
    $address1 = trim($_POST["address1"] ?? "");
    $address2 = trim($_POST["address2"] ?? "");
    $city = trim($_POST["city"] ?? "");
    $telephone = trim($_POST["telephone"] ?? "");
    $mobile = trim($_POST["mobile"] ?? "");

    // Check required fields, password rules and the ten-digit mobile number.
    if (
        $username == "" ||
        $password == "" ||
        $firstname == "" ||
        $surname == "" ||
        $address1 == "" ||
        $city == "" ||
        $mobile == ""
    ) {
        $error = "Please fill in all required fields.";
    }
    elseif (strlen($password) != 6) {
        $error = "Password must be exactly 6 characters.";
    }
    elseif ($password != $confirm_password) {
        $error = "Passwords do not match.";
    }
    elseif (!preg_match("/^[0-9]{10}$/", $mobile)) {
        $error = "Mobile must contain exactly 10 digits.";
    }
    else {

        // Check whether someone already uses this username.
        $stmt = $conn->prepare(
            "select Username from Users where Username = ?"
        );

        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $error = "Username already exists.";
        }
        else {

            // Hash the password before saving it in the database.
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            // Use placeholders to save the reader details safely.
            $insert = $conn->prepare(
                "insert into Users
                (Username, Password, FirstName, Surname,
                 AddressLine1, AddressLine2, City,
                 Telephone, Mobile)
                values (?, ?, ?, ?, ?, ?, ?, ?, ?)"
            );

            $insert->bind_param(
                "sssssssss",
                $username,
                $hashed_password,
                $firstname,
                $surname,
                $address1,
                $address2,
                $city,
                $telephone,
                $mobile
            );

            if ($insert->execute()) {
                $insert->close();
                $stmt->close();
                // Redirect to login and show the account-created message.
                header("Location: login.php?registered=1", true, 303);
                exit();
            }
            else {
                $error = "Registration failed. Please try again.";
            }

            $insert->close();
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
    <title>Register · The Library</title>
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
            <a href="login.php" >Login</a>
            <a href="register.php" aria-current="page">Register</a>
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
            <div class="catalogue-heading"><p class="eyebrow">Join the library</p>
                <h1 id="account-heading">Create an account<span>.</span></h1>
                <p>Your next chapter starts here.</p>
            </div>
            <?php if ($error !== ""): ?>
            <div class="account-error" role="alert" tabindex="-1" data-server-error><?php echo htmlspecialchars($error, ENT_QUOTES, "UTF-8"); ?></div>
            <?php endif; ?>
            <form class="account-form" action="register.php" method="post">
<p class="field-hint required-note">All fields are required unless marked optional.</p>
<fieldset><legend>Account details</legend><div class="account-fields"><div class="filter-field"><label for="account-username">Username</label><input id="account-username" name="username" type="text" required autocomplete="username" autocapitalize="none" spellcheck="false" value="<?php echo htmlspecialchars((string) ($_POST["username"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" ></div>
<div class="filter-field"><label for="account-password">Password</label><input id="account-password" name="password" type="password" required autocomplete="new-password" aria-describedby="account-password-hint" minlength="6" maxlength="6"><p class="field-hint" id="account-password-hint">Use exactly 6 characters.</p></div>
<div class="filter-field"><label for="account-confirm_password">Confirm password</label><input id="account-confirm_password" name="confirm_password" type="password" required autocomplete="new-password" aria-describedby="account-confirm_password-hint" minlength="6" maxlength="6"><p class="field-hint" id="account-confirm_password-hint">Enter the same password again.</p></div>
</div></fieldset><fieldset><legend>About you</legend><div class="account-fields"><div class="filter-field"><label for="account-firstname">First name</label><input id="account-firstname" name="firstname" type="text" required autocomplete="given-name" value="<?php echo htmlspecialchars((string) ($_POST["firstname"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" ></div>
<div class="filter-field"><label for="account-surname">Surname</label><input id="account-surname" name="surname" type="text" required autocomplete="family-name" value="<?php echo htmlspecialchars((string) ($_POST["surname"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" ></div>
</div></fieldset><fieldset><legend>Address &amp; contact</legend><div class="account-fields"><div class="filter-field"><label for="account-address1">Address line 1</label><input id="account-address1" name="address1" type="text" required autocomplete="address-line1" value="<?php echo htmlspecialchars((string) ($_POST["address1"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" ></div>
<div class="filter-field"><label for="account-address2">Address line 2 <span>(optional)</span></label><input id="account-address2" name="address2" type="text" autocomplete="address-line2" value="<?php echo htmlspecialchars((string) ($_POST["address2"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" ></div>
<div class="filter-field"><label for="account-city">City</label><input id="account-city" name="city" type="text" required autocomplete="address-level2" value="<?php echo htmlspecialchars((string) ($_POST["city"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" ></div>
<div class="filter-field"><label for="account-telephone">Telephone <span>(optional)</span></label><input id="account-telephone" name="telephone" type="tel" autocomplete="tel" value="<?php echo htmlspecialchars((string) ($_POST["telephone"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" ></div>
<div class="filter-field"><label for="account-mobile">Mobile</label><input id="account-mobile" name="mobile" type="tel" required autocomplete="tel-national" value="<?php echo htmlspecialchars((string) ($_POST["mobile"] ?? ""), ENT_QUOTES, "UTF-8"); ?>" aria-describedby="account-mobile-hint" pattern="[0-9]{10}" maxlength="10" inputmode="numeric" placeholder="e.g. 0123456789" title="Enter exactly 10 digits, without spaces or a plus sign."><p class="field-hint" id="account-mobile-hint">10 digits, with no spaces or + sign.</p></div>
</div></fieldset><button class="catalogue-button account-submit" type="submit">Create account</button>
<p class="field-hint">After registering, you’ll go to the login page.</p></form>
            <p class="account-switch">Already have an account? <a href="login.php">Login here</a></p>
        </section>
    </main>
    <footer class="library-footer"><p>The Library</p><p>A new chapter awaits.</p><a href="login.php">Login</a></footer>
</body>
</html>
