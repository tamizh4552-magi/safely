<?php
session_start();
include("tools/config/db_connection.php");

if (!isset($_GET['id']) || empty($_GET['id'])) {
    $_SESSION['error'] = "User ID not provided.";
    header("Location: user_list.php");
    exit();
}

$id = (int) $_GET['id'];

// ✅ Check if user exists
$check = mysqli_query($conn, "SELECT id FROM users WHERE id = '$id'");
if (!$check || mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "User not found.";
    header("Location: user_list.php");
    exit();
}

// ✅ Delete user
$delete = mysqli_query($conn, "DELETE FROM users WHERE id = '$id'");

if ($delete) {
    $_SESSION['success'] = "User deleted successfully.";
} else {
    $_SESSION['error'] = "Failed to delete user.";
}

header("Location: user_list.php");
exit();
?>
