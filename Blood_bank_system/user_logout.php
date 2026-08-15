<?php
session_start();

// Unset only user/donor specific session variables
unset($_SESSION['user_id']);
unset($_SESSION['username']);
unset($_SESSION['email']);
unset($_SESSION['role']);

// Optional: If you want to wipe out the whole session safely
// session_destroy();

// Redirect back to the gateway login page
header("Location: index.php");
exit();
?>