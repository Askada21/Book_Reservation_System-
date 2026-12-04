
<?php

// Open the current session before clearing it.
session_start();

// Remove the user details saved in this session.
$_SESSION = array();

// Expire the browser cookie that identifies this session.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        "",
        time() - 42000,
        $params["path"],
        $params["domain"],
        $params["secure"],
        $params["httponly"]
    );
}

// Delete the session on the server.
session_destroy();

// Return the reader to the login screen.
header("Location: login.php");
exit();

?>
