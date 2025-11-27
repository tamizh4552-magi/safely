<?php
session_start();
include("tools/config/db_connection.php");

// Accept ID from POST or GET
$id = 0;

if (isset($_POST['id'])) {
    $id = intval($_POST['id']);
} elseif (isset($_GET['id'])) {
    $id = intval($_GET['id']);
}

if ($id > 0) {

    // Prepared statement - PHP 5.6 compatible
    $stmt = mysqli_prepare($conn, "UPDATE requests SET isprint = 1 WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $id);

    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "✅ Request approved successfully.";
    } else {
        $_SESSION['error'] = "❌ Database error: Could not approve request.";
    }

    mysqli_stmt_close($stmt);

} else {
    $_SESSION['error'] = "❌ Invalid or missing request ID.";
}

// Redirect
header("Location: requests_list.php");
exit();
?>
