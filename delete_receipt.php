<?php
session_start();
include("tools/config/db_connection.php");

// Prevent direct access
if (!isset($_GET['id'])) {
    header("Location: product_list.php");
    exit;
}

$receipt_id = intval($_GET['id']);

// Check receipt exists
$check = mysqli_query($conn, "SELECT * FROM product_receipts WHERE id = '$receipt_id'");
if (mysqli_num_rows($check) == 0) {
    $_SESSION['error'] = "Receipt not found.";
    header("Location: product_list.php");
    exit;
}

// Fetch items before deleting (to revert stock)
$items_q = mysqli_query($conn, "SELECT * FROM product_receipt_items WHERE receipt_id = '$receipt_id'");

while ($item = mysqli_fetch_assoc($items_q)) {
    $product_name = mysqli_real_escape_string($conn, $item['product_name']);
    $received_qty = intval($item['received_qty']);

    // Rollback stock
    mysqli_query($conn, "UPDATE masters_product 
                         SET stock = stock - $received_qty 
                         WHERE name = '$product_name'");
}

// Delete receipt items first
mysqli_query($conn, "DELETE FROM product_receipt_items WHERE receipt_id = '$receipt_id'");

// Delete receipt header
mysqli_query($conn, "DELETE FROM product_receipts WHERE id = '$receipt_id'");

// Success message
$_SESSION['success'] = "Receipt deleted successfully.";

header("Location: product_list.php");
exit;
?>
