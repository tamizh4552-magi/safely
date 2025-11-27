<?php
session_start();
include("tools/config/db_connection.php");

// Prevent direct access
if (!isset($_GET['id'])) {
    header("Location: product_list.php");
    exit;
}

$receipt_id = intval($_GET['id']);

// Fetch header data
$header_q = mysqli_query($conn, "SELECT * FROM product_receipts WHERE id = $receipt_id");
$header = mysqli_fetch_assoc($header_q);

// If not found
if (!$header) {
    $_SESSION['error'] = "Receipt not found.";
    header("Location: product_list.php");
    exit;
}

/*
  Fetch receipt items and join to masters_product to get product name.
  This assumes product_receipt_items has product_id (recommended).
  If your table actually uses product_name column, remove the JOIN and
  select pri.product_name instead.
*/
$items_q = mysqli_query($conn, "
    SELECT pri.*, p.name AS product_name, p.description AS master_description
    FROM product_receipt_items pri
    LEFT JOIN masters_product p ON p.id = pri.product_id
    WHERE pri.receipt_id = $receipt_id
    ORDER BY pri.id ASC
");
?>
<?php 
include("menu/header.php"); ?>


<div class="container">
    <div class="card shadow p-4">

        <div class="d-flex justify-content-between mb-3">
            <h4>Product Receipt</h4>
            <a href="product_list.php" class="btn btn-secondary btn-sm">Back</a>
        </div>

        <div class="row mb-3">
            <div class="col-md-3">
                <strong>Invoice No:</strong><br>
                <?= htmlspecialchars($header['invoice_no']); ?>
            </div>
            <div class="col-md-3">
                <strong>Invoice Date:</strong><br>
                <?= htmlspecialchars($header['invoice_date']); ?>
            </div>
            <div class="col-md-3">
                <strong>PO No:</strong><br>
                <?= htmlspecialchars($header['po_no']); ?>
            </div>
            <div class="col-md-3">
                <strong>PO Date:</strong><br>
                <?= htmlspecialchars($header['po_date']); ?>
            </div>
        </div>

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Product Name</th>
                <th>Description</th>
                <th>Stock Qty</th>
                <th>Received Qty</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $i = 1;
            if ($items_q && mysqli_num_rows($items_q) > 0) {
                while ($row = mysqli_fetch_assoc($items_q)) {
                    // Prefer joined product name; fall back to stored product_name if present
                    $prodName = '';
                    if (!empty($row['product_name'])) {
                        $prodName = $row['product_name'];
                    } elseif (isset($row['product_name']) && $row['product_name'] !== '') {
                        $prodName = $row['product_name'];
                    } elseif (!empty($row['product_id'])) {
                        // If product_id exists but name missing, show id as fallback
                        $prodName = 'Product ID: ' . intval($row['product_id']);
                    } else {
                        $prodName = '—';
                    }

                    // Description: prefer item description, then master description
                    $desc = '';
                    if (!empty($row['description'])) {
                        $desc = $row['description'];
                    } elseif (!empty($row['master_description'])) {
                        $desc = $row['master_description'];
                    } else {
                        $desc = '—';
                    }

                    $stock_qty = isset($row['stock_qty']) ? intval($row['stock_qty']) : 0;
                    $received_qty = isset($row['received_qty']) ? intval($row['received_qty']) : 0;
                    ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($prodName); ?></td>
                        <td><?php echo htmlspecialchars($desc); ?></td>
                        <td><?php echo $stock_qty; ?></td>
                        <td><?php echo $received_qty; ?></td>
                    </tr>
                <?php
                }
            } else {
                echo '<tr><td colspan="5" class="text-center">No items found</td></tr>';
            }
            ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
