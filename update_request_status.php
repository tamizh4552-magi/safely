<?php
session_start();
include("tools/config/db_connection.php");

if(isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    if($id > 0){
        $query = "UPDATE requests SET isprint=1 WHERE id='$id'";
        mysqli_query($conn, $query);
        $_SESSION['success'] = "Request approved successfully.";
    } else {
        $_SESSION['error'] = "Invalid request ID.";
    }
} else {
    $_SESSION['error'] = "Request ID missing.";
}

header("Location: requests_list.php"); // redirect back to list
exit();
?>
