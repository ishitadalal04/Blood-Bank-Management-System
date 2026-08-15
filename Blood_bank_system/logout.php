<?php
session_start();

// 1. Unset all active session variables
$_SESSION = array();

// 2. Destroy the physical session cookie if it exists
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Clear and destroy the session 
session_destroy();

// 4. Securely redirect back to the main gateway landing page
header("Location: index.php");
exit();
?>