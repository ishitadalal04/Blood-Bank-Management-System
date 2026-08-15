<?php
session_start();
// Security validation layer check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include('config/db.php');

// Verify standard parameters passed via query string routing
if (isset($_GET['id']) && !empty($_GET['id'])) {
    $request_id = mysqli_real_escape_string($conn, $_GET['id']);

    // Attempt updating using 'id' as primary key identifier
    $query = "UPDATE blood_requests SET status = 'Rejected' WHERE id = '$request_id'";
    $execute = mysqli_query($conn, $query);

    // Fallback logic to check legacy request_id mapping structure if row wasn't altered
    if (!$execute || mysqli_affected_rows($conn) === 0) {
        $fallback_query = "UPDATE blood_requests SET status = 'Rejected' WHERE request_id = '$request_id'";
        mysqli_query($conn, $fallback_query);
    }

    // Return to main administrator requirements directory view
    header("Location: requests.php");
    exit();
} else {
    header("Location: requests.php");
    exit();
}
?>