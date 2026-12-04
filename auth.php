
<?php

// Read the session so we can check who is logged in.
session_start();

// Send visitors to the login page if they have not logged in.
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
