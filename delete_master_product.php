<?php
session_start();
include("tools/config/db_connection.php");

// ✅ Validate ID
if (!isset($_GET['id']) || $_GET['id'] == '') {
    $_SESSION['error'] = "Invalid Product ID";
    header("Location: Masters_product_list.php");
    exit;
}

$id = intval($_GET['id']);

// ✅ Check if product exists
$check_sql = mysqli_query($conn, "SELECT id FROM masters_product WHERE id = $id");

if (mysqli_num_rows($check_sql) == 0) {
    $_SESSION['error'] = "Product not found";
    header("Location: Masters_product_list.php");
    exit;
}

// ✅ Delete product
$delete_sql = "DELETE FROM masters_product WHERE id = $id";
$delete_result = mysqli_query($conn, $delete_sql);

if ($delete_result) {
    $_SESSION['success'] = "Product deleted successfully.";
    header("Location: Masters_product_list.php");
    exit;
} else {
     $_SESSION['error'] = "Delete failed";
    header("Location: Masters_product_list.php");
    exit;
}
?>
