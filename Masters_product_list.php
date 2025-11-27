<?php
include("menu/header.php");
include("tools/config/db_connection.php");

// Fetch products
$result = mysqli_query($conn, "SELECT * FROM masters_product ORDER BY id DESC");
?>

<style>
/* ===== Page Base ===== */
body {
    background-color: #f1f4f7;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

.card {
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    border: none;
}

/* ===== Table Styles ===== */
#usersTable {
    border-collapse: separate !important;
    border-spacing: 0;
    overflow: hidden;
    border-radius: 12px;
}

#usersTable thead {
    background: linear-gradient(45deg, #1f2937, #111827);
    color: #fff;
}

#usersTable thead th {
    text-align: center;
    font-size: 13px;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    border: none;
    padding: 14px 10px;
}

#usersTable tbody tr {
    transition: all 0.2s ease-in-out;
}

#usersTable tbody tr:hover {
    background-color: #eef6ff;
    transform: scale(1.002);
}

#usersTable td {
    padding: 12px 10px;
    font-size: 14px;
    border-top: 1px solid #eaeaea;
    text-align: center;
}

/* Rounded header corners */
#usersTable thead th:first-child {
    border-top-left-radius: 12px;
}
#usersTable thead th:last-child {
    border-top-right-radius: 12px;
}

/* ===== Action Buttons ===== */
.action-btn {
    padding: 6px 12px;
    border-radius: 8px;
    font-size: 12px;
    border: none;
    transition: 0.2s ease;
    text-decoration: none;
}

.btn-edit {
    background: #0d6efd;
    color: #fff;
}

.btn-delete {
    background: #dc3545;
    color: #fff;
}

.btn-edit:hover {
    background: #0b5ed7;
}
.btn-delete:hover {
    background: #b02a37;
}

/* Card header */
.card-header {
    font-weight: 600;
    font-size: 16px;
    border-radius: 16px 16px 0 0 !important;
}

.table-responsive {
    border-radius: 14px;
    overflow: hidden;
}
</style>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Masters Product List</h1>

        <?php
        if(isset($_SESSION['success'])) {
            echo '<div class="alert alert-success">'.$_SESSION['success'].'</div>';
            unset($_SESSION['success']);
        }

        if(isset($_SESSION['error'])) {
            echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
            unset($_SESSION['error']);
        }
        ?>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-box me-1"></i> Product Master List
                <a href="add_user_Masters.php" class="btn btn-primary btn-sm float-end">
                    <i class="fas fa-plus"></i> Add New
                </a>
            </div>

            <div class="card-body table-responsive">
                <table class="table" id="usersTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Product Name</th>
                            <th>Description</th>
                            <th>Stock</th>
                            <th>Created At</th>
                            <th width="160">Actions</th>
                        </tr>
                    </thead>
                    <tbody>

                        <?php if (mysqli_num_rows($result) > 0) { ?>
                            <?php while ($row = mysqli_fetch_assoc($result)) { ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($row['id']); ?></td>
                                    <td><?php echo htmlspecialchars($row['name']); ?></td>
                                    <td><?php echo htmlspecialchars($row['description']); ?></td>
                                    <td><?php echo htmlspecialchars($row['stock']); ?></td>
                                    <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                                    <td>
                                        <a href="edit_master_product.php?id=<?php echo $row['id']; ?>" class="action-btn btn-edit">
                                            Edit
                                        </a>
                                        <a href="delete_master_product.php?id=<?php echo $row['id']; ?>" 
                                           class="action-btn btn-delete"
                                           onclick="return confirm('Are you sure you want to delete this product?');">
                                            Delete
                                        </a>
                                    </td>
                                </tr>
                            <?php } ?>
                        <?php } else { ?>
                            <tr>
                                <td colspan="6" class="text-center text-danger">No products found</td>
                            </tr>
                        <?php } ?>

                    </tbody>
                </table>
            </div>
        </div>
    </div>
</main>

<?php include("menu/footer.php"); ?>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- DataTables CSS & JS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
$(document).ready(function () {
    $('#usersTable').DataTable({
        "paging": true,
        "searching": true,
        "ordering": true,
        "responsive": true
    });
});
</script>