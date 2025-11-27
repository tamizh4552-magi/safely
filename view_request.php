<?php
include("menu/header.php");
include("tools/config/db_connection.php");

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Invalid Request ID");
}

$request_id = (int)$_GET['id'];

// Debug: check DB connection
if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}

// Run query safely
$req_sql = mysqli_query($conn, "
    SELECT r.*, u.username 
    FROM requests r 
    LEFT JOIN users u ON u.id = r.user_id 
    WHERE r.id = $request_id
");

if (!$req_sql) {
    die("SQL Error: " . mysqli_error($conn));
}

$request = mysqli_fetch_assoc($req_sql);

if (!$request) {
    die("Request not found");
}
?>


<main>
<div class="container-fluid px-4">
    <h1 class="mt-4">View Request</h1>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Request ID:</strong> <?php echo (int)$request['id']; ?></p>
            <p><strong>User Name:</strong> <?php echo htmlspecialchars($request['username']); ?></p>
            <p><strong>Date:</strong> <?php echo htmlspecialchars($request['request_date']); ?></p>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-table me-1"></i> Requested Items
        </div>

        <div class="card-body">
            <table class="table table-bordered">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Description</th>
                        <th>Available Stock</th>
                        <th>Requested Qty</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $i = 1;

                $items_sql = mysqli_query($conn, "
                    SELECT ri.*, p.name, p.description, p.stock 
                    FROM request_items ri
                    LEFT JOIN masters_product p ON p.id = ri.product_id
                    WHERE ri.request_id = ".$request_id."
                ");

                if ($items_sql && mysqli_num_rows($items_sql) > 0) {
                    while ($row = mysqli_fetch_assoc($items_sql)) {
                ?>
                    <tr>
                        <td><?php echo $i++; ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['description']); ?></td>
                        <td><?php echo (int)$row['stock']; ?></td>
                        <td><?php echo (int)$row['qty']; ?></td>
                    </tr>
                <?php
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center'>No items found</td></tr>";
                }
                ?>
                </tbody>
            </table>

            <a href="requests_list.php" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
</main>

<?php include("menu/footer.php"); ?>
