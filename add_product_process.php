<?php
// ✅ Start session FIRST
session_start();

include("tools/config/db_connection.php");

// ✅ Prevent direct access
if (!isset($_POST['register'])) {
    header("Location: product_add.php");
    exit;
}

// ✅ Collect form values
$invoice_no   = isset($_POST['invoice_no']) ? mysqli_real_escape_string($conn, $_POST['invoice_no']) : '';
$invoice_date = isset($_POST['invoice_date']) ? $_POST['invoice_date'] : '';
$po_no        = isset($_POST['po_no']) ? mysqli_real_escape_string($conn, $_POST['po_no']) : '';
$po_date      = isset($_POST['po_date']) ? $_POST['po_date'] : '';

// ✅ Product arrays
$product_id    = isset($_POST['product_id']) ? $_POST['product_id'] : array();
$description   = isset($_POST['description']) ? $_POST['description'] : array();
$stock_qty     = isset($_POST['stock_qty']) ? $_POST['stock_qty'] : array();
$received_qty  = isset($_POST['received_qty']) ? $_POST['received_qty'] : array();

// ✅ Validation
if ($invoice_no == '' || $invoice_date == '') {
    $_SESSION['error'] = "Invoice No and Date are required.";
    header("Location: product_add.php");
    exit;
}

// ✅ Begin MySQL Transaction
mysqli_autocommit($conn, FALSE);

// ✅ Insert header
$insert_header = "
    INSERT INTO product_receipts (invoice_no, invoice_date, po_no, po_date)
    VALUES ('$invoice_no', '$invoice_date', '$po_no', '$po_date')
";

if (!mysqli_query($conn, $insert_header)) {
    mysqli_rollback($conn);
    $_SESSION['error'] = "Failed to save receipt header: " . mysqli_error($conn);
    header("Location: product_add.php");
    exit;
}

// ✅ Get inserted receipt ID
$receipt_id = mysqli_insert_id($conn);

// ✅ Loop through items
for ($i = 0; $i < count($product_id); $i++) {

    $pid  = isset($product_id[$i]) ? (int)$product_id[$i] : 0;
    $desc = isset($description[$i]) ? mysqli_real_escape_string($conn, $description[$i]) : '';
    $stock = isset($stock_qty[$i]) ? (int)$stock_qty[$i] : 0;
    $recv  = isset($received_qty[$i]) ? (int)$received_qty[$i] : 0;

    if ($pid == 0 || $recv <= 0) {
        continue;
    }

    // ✅ Insert item
    $insert_item = "
        INSERT INTO product_receipt_items 
        (receipt_id, product_id, description, stock_qty, received_qty)
        VALUES 
        ($receipt_id, $pid, '$desc', $stock, $recv)
    ";

    if (!mysqli_query($conn, $insert_item)) {
        mysqli_rollback($conn);
        $_SESSION['error'] = "Failed to save line item: " . mysqli_error($conn);
        header("Location: product_add.php");
        exit;
    }

    // ✅ Update stock safely by ID
    if (!mysqli_query($conn, "
        UPDATE masters_product 
        SET stock = stock + $recv 
        WHERE id = $pid
    ")) {
        mysqli_rollback($conn);
        $_SESSION['error'] = "Failed to update stock: " . mysqli_error($conn);
        header("Location: product_add.php");
        exit;
    }
}

// ✅ Commit transaction
mysqli_commit($conn);
mysqli_autocommit($conn, TRUE);

// ✅ Success message
$_SESSION['success'] = "Product registered successfully.";

// ✅ Redirect safely
header("Location: product_list.php");
exit;
?>
