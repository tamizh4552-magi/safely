<?php
session_start();
include("menu/header.php");
include("tools/config/db_connection.php");
?>

<style>
body {
    background-color: #f1f4f7;
    font-family: "Segoe UI", Tahoma, sans-serif;
}

.card {
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    border: none;
}

#receiptTable thead {
    background: #111827;
    color: #fff;
}

#receiptTable th, #receiptTable td {
    text-align: center;
    vertical-align: middle;
}
</style>

<main>
<div class="container-fluid px-4">

    <h1 class="mt-4">Product Receipts</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Receipt List</li>
    </ol>

    <?php
    // ✅ Flash messages
    if(isset($_SESSION['success'])) {
        echo '<div class="alert alert-success">'.$_SESSION['success'].'</div>';
        unset($_SESSION['success']);
    }

    if(isset($_SESSION['error'])) {
        echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
        unset($_SESSION['error']);
    }
    ?>

    <div class="card">
        <div class="card-header bg-primary text-white">
            Product Receipt History
            <a href="product_add.php" class="btn btn-sm btn-light float-end">+ New Receipt</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="receiptTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Invoice No</th>
                            <th>Invoice Date</th>
                            <th>PO No</th>
                            <th>PO Date</th>
                            <th>Total Items</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sql = "
                        SELECT pr.*, 
                               COUNT(pi.id) AS total_items
                        FROM product_receipts pr
                        LEFT JOIN product_receipt_items pi 
                            ON pr.id = pi.receipt_id
                        GROUP BY pr.id
                        ORDER BY pr.id DESC
                    ";

                    $res = mysqli_query($conn, $sql);
                    $i = 1;

                    if ($res && mysqli_num_rows($res) > 0) {
                        while ($row = mysqli_fetch_assoc($res)) {
                    ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo htmlspecialchars($row['invoice_no']); ?></td>
                            <td><?php echo htmlspecialchars($row['invoice_date']); ?></td>
                            <td><?php echo htmlspecialchars($row['po_no']); ?></td>
                            <td><?php echo htmlspecialchars($row['po_date']); ?></td>
                            <td><?php echo (int)$row['total_items']; ?></td>
                            <td>
                                <a href="view_receipt.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-info">View</a>
                                <a href="edit_receipt.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">Edit</a>
                                <a href="delete_receipt.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure to delete this receipt?');">
                                   Delete
                                </a>
                            </td>
                        </tr>
                    <?php
                        }
                    } else {
                        echo '<tr><td colspan="7" class="text-center">No records found</td></tr>';
                    }
                    ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
</main>

<?php include("menu/footer.php"); ?>

<!-- ✅ DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script>
$(document).ready(function(){
    $('#receiptTable').DataTable();
});
</script>
