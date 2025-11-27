<?php
session_start();
include("menu/header.php");
include("tools/config/db_connection.php");

// Fetch all requests with user info
$requests_sql = mysqli_query($conn, "
    SELECT r.id AS request_id, r.request_date, u.username
    FROM requests r
    LEFT JOIN users u ON u.id = r.user_id
    ORDER BY r.request_date DESC
");
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.card { border-radius: 0.75rem; box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,0.15); }
.card-header { font-weight: 600; }
.table th, .table td { vertical-align: middle; text-align: center; }
.btn-sm { padding: 0.25rem 0.5rem; font-size: 0.8rem; }
</style>

<main>
<div class="container-fluid px-2 px-md-4">
    <h1 class="mt-4">Request Report</h1>

    <!-- Alerts -->
    <?php if (!empty($_SESSION['error'])): ?>
        <div class="alert alert-danger"><?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?></div>
    <?php endif; ?>
    <?php if (!empty($_SESSION['success'])): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            Requests History
            <a href="report.php" class="btn btn-sm btn-light float-end">Refresh</a>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-sm" id="requestsTable">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Request ID</th>
                        <th>User</th>
                        <th>Date</th>
                        <th>Products</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 1;
                if ($requests_sql && mysqli_num_rows($requests_sql) > 0) {
                    while ($req = mysqli_fetch_assoc($requests_sql)) {

                        // Fetch products for each request
                        $items_sql = mysqli_query($conn, "
                            SELECT ri.qty, p.name
                            FROM request_items ri
                            LEFT JOIN masters_product p ON p.id = ri.product_id
                            WHERE ri.request_id = '".$req['request_id']."'
                        ");

                        $product_list = [];
                        if ($items_sql && mysqli_num_rows($items_sql) > 0) {
                            while ($item = mysqli_fetch_assoc($items_sql)) {
                                $product_list[] = htmlspecialchars($item['name'])." (Qty: ".intval($item['qty']).")";
                            }
                        } else {
                            $product_list[] = 'No products';
                        }
                        ?>
                        <tr>
                            <td><?php echo $i++; ?></td>
                            <td><?php echo $req['request_id']; ?></td>
                            <td><?php echo htmlspecialchars($req['username']); ?></td>
                            <td><?php echo $req['request_date']; ?></td>
                            <td><?php echo implode('<br>', $product_list); ?></td>
                            <td>
                                <a href="view_request.php?id=<?php echo $req['request_id']; ?>" class="btn btn-primary btn-sm">View</a>
                                <a href="edit_request.php?id=<?php echo $req['request_id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                                <a href="delete_request.php?id=<?php echo $req['request_id']; ?>" class="btn btn-danger btn-sm"
                                   onclick="return confirm('Are you sure you want to delete this request?');">Delete</a>
                            </td>
                        </tr>
                    <?php
                    }
                } else {
                    echo '<tr><td colspan="6" class="text-center text-danger">No requests found</td></tr>';
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</main>

<?php include("menu/footer.php"); ?>

<!-- jQuery + Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
