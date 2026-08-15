<?php
session_start();

// 1. Verify that an administrator is logged in before allowing a deletion
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// 2. Include your database connection setup code file link
include('config/db.php');

// 3. Confirm that a valid donor ID exists in the request parameters
if (isset($_GET['id']) && !empty($_GET['id'])) {
    
    // Sanitize the structural URL entry to prevent SQL Injection exploits
    $donor_id = mysqli_real_escape_string($conn, $_GET['id']);
    
    // Execute the row deletion matching your system key identifiers
    $delete_query = "DELETE FROM donors WHERE donor_id = '$donor_id'";
    
    if (mysqli_query($conn, $delete_query)) {
        // Use a clean JavaScript notification then return home automatically
        echo "<script>
                alert('Donor profile successfully removed from database ledger.');
                window.location.href = 'donors.php';
              </script>";
        exit();
    } else {
        // Display database error message if query structural evaluation fails
        die("Error processing profile deletion: " . mysqli_error($conn));
    }

} else {
    // If no explicit target index parameter was received, go back to panel view layout 
    header("Location: donors.php");
    exit();
}

// Close the active database thread connection link if configured properly
if (isset($conn)) {
    mysqli_close($conn);
}
?>