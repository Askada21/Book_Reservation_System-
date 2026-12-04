<!--connect PHP to the library.db database-->
<?php

// Local XAMPP settings used to connect to the library database.
$host = "localhost";
$username = "root";
$password = "";
$database = "library.db";

// Open the database connection for the other PHP pages.
$conn = new mysqli($host, $username, $password, $database);

// Log connection errors and show the visitor a simple message.
if ($conn->connect_error) {
    error_log($conn->connect_error);
    die("Database connection failed.");
}

// Support text containing accents and other Unicode characters.
$conn->set_charset("utf8mb4");

?>
