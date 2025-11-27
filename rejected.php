<?php
session_start();
include("tools/config/db_connection.php");

// Check if ID exists in URL
if (isset($_GET['id'])) {

    // Sanitize and validate the ID
    $id = intval($_GET['id']);

    if ($id > 0) {

        // Use prepared statement for safety (PHP 5.6 compatible)
        $stmt = mysqli_prepare($conn, "UPDATE requests SET isprint = 2 WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['success'] = "Request Rejected successfully.";
        } else {
            $_SESSION['error'] = "Database error: Could not approve request.";
        }

        mysqli_stmt_close($stmt);

    } else {
        $_SESSION['error'] = "Invalid request ID.";
    }

} else {
    $_SESSION['error'] = "Request ID missing.";
}

// Redirect back to list
header("Location: requests_list.php");
exit();
?>
