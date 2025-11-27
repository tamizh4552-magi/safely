<?php
session_start();
include("tools/config/db_connection.php");

// Prevent direct access
if (!isset($_GET['id'])) {
    header("Location: product_list.php");
    exit;
}

$receipt_id = intval($_GET['id']);

// Fetch header
$header_q = mysqli_query($conn, "SELECT * FROM product_receipts WHERE id='$receipt_id'");
$header = mysqli_fetch_assoc($header_q);

// Fetch items
$items_q = mysqli_query($conn, "SELECT * FROM product_receipt_items WHERE receipt_id='$receipt_id'");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Receipt</title>
    <link rel="stylesheet" href="assets/bootstrap.min.css">
</head>
<body class="bg-light p-4">

<div class="container">
    <div class="card p-4 shadow">
        <h4 class="mb-3">Edit Product Receipt</h4>

        <?php if(isset($_SESSION['error'])){ ?>
            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
        <?php } ?>

        <form method="post" action="update_receipt.php">
            <input type="hidden" name="receipt_id" value="<?php echo $receipt_id; ?>">

            <div class="row mb-3">
                <div class="col-md-3">
                    <label>Invoice No</label>
                    <input type="text" name="invoice_no" class="form-control" value="<?php echo $header['invoice_no']; ?>" required>
                </div>

                <div class="col-md-3">
                    <label>Invoice Date</label>
                    <input type="date" name="invoice_date" class="form-control" value="<?php echo $header['invoice_date']; ?>" required>
                </div>

                <div class="col-md-3">
                    <label>PO No</label>
                    <input type="text" name="po_no" class="form-control" value="<?php echo $header['po_no']; ?>">
                </div>

                <div class="col-md-3">
                    <label>PO Date</label>
                    <input type="date" name="po_date" class="form-control" value="<?php echo $header['po_date']; ?>">
                </div>
            </div>

            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Product Name</th>
                        <th>Description</th>
                        <th>Stock</th>
                        <th>Received Qty</th>
                        <th>Delete</th>
                    </tr>
                </thead>
                <tbody id="itemRows">
                <?php while($row = mysqli_fetch_assoc($items_q)) { ?>
                    <tr>
                        <td>
                            <input type="hidden" name="item_id[]" value="<?php echo $row['id']; ?>">
                            <input type="text" name="product_name[]" class="form-control" value="<?php echo $row['product_name']; ?>" required>
                        </td>
                        <td><input type="text" name="description[]" class="form-control" value="<?php echo $row['description']; ?>"></td>
                        <td><input type="number" name="stock_qty[]" class="form-control" value="<?php echo $row['stock_qty']; ?>"></td>
                        <td><input type="number" name="received_qty[]" class="form-control" value="<?php echo $row['received_qty']; ?>"></td>
                        <td class="text-center">
                            <button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">X</button>
                        </td>
                    </tr>
                <?php } ?>
                </tbody>
            </table>

            <button type="button" onclick="addRow()" class="btn btn-primary btn-sm mb-3">+ Add Row</button>

            <div class="text-end">
                <button type="submit" name="update" class="btn btn-success">Update Receipt</button>
                <a href="product_list.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>

<script>
function addRow() {
    var row = `
    <tr>
        <td><input type="hidden" name="item_id[]" value="new"><input type="text" name="product_name[]" class="form-control" required></td>
        <td><input type="text" name="description[]" class="form-control"></td>
        <td><input type="number" name="stock_qty[]" class="form-control" value="0"></td>
        <td><input type="number" name="received_qty[]" class="form-control" value="0"></td>
        <td class="text-center"><button type="button" class="btn btn-danger btn-sm" onclick="removeRow(this)">X</button></td>
    </tr>`;
    document.getElementById("itemRows").insertAdjacentHTML('beforeend', row);
}

function removeRow(btn) {
    btn.closest('tr').remove();
}
</script>

</body>
</html>
