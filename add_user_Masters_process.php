<?php
session_start();
include("tools/config/db_connection.php");

if(isset($_POST['register'])) {

    // Get & sanitize form data
    $name = mysqli_real_escape_string($conn, $_POST['product_name']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $qty = (int) $_POST['qty'];

    // Basic validation
    if($name == "" || $description == "") {
        $_SESSION['error'] = "All fields are required.";
        header("Location: add_user_Masters.php");
        exit();
    }

    // Insert query
    $sql = "INSERT INTO masters_product (name, description, stock, created_at)
            VALUES ('$name', '$description', '$qty', NOW())";

    $result = mysqli_query($conn, $sql);

    if($result) {
        $_SESSION['success'] = "Product added successfully.";
        header("Location: masters_product_list.php");
        exit();
    } else {
        $_SESSION['error'] = "Database error: " . mysqli_error($conn);
        header("Location: add_user_Masters.php");
        exit();
    }
} else {
    header("Location: add_user_Masters.php");
    exit();
}
?>
