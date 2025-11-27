<?php
session_start();
include("menu/header1.php");
include("tools/config/db_connection.php");

// Load users
$users = mysqli_query($conn, "SELECT id, username FROM users ORDER BY username ASC");

// Load products
$products = mysqli_query($conn, "SELECT id, name, description, stock FROM masters_product ORDER BY name ASC");

// Logged-in user
$session_user_id = "";
if (isset($_SESSION['user_id'])) {
    $session_user_id = $_SESSION['user_id'];
}
?>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.card { border-radius: 0.75rem; box-shadow: 0 0.25rem 0.75rem rgba(0,0,0,0.15); }
.card-header { font-weight: 600; }
.table th, .table td { vertical-align: middle; }
.table th { text-align: center; }
.btn-sm { padding: 0.25rem 0.5rem; font-size: 0.8rem; }
@media (max-width: 576px) { .table-responsive { overflow-x: auto; } }
</style>

<main>
<div class="container-fluid px-2 px-md-4">
    <h1 class="mt-4">Requests</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">Add Requests</li>
    </ol>

    <!-- Alerts -->
    <?php if (isset($_SESSION['error'])) { ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php echo htmlspecialchars($_SESSION['error']); unset($_SESSION['error']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <?php if (isset($_SESSION['success'])) { ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?php echo htmlspecialchars($_SESSION['success']); unset($_SESSION['success']); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php } ?>

    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-plus"></i> Register New Request
        </div>

        <div class="card-body">
            <form action="add_requests1_process.php" method="post">

                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label>Name</label>
                        <input type="text" name="name" class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-3">
                        <label>Mobile</label>
                        <input type="text" name="mobile" class="form-control form-control-sm">
                    </div>

                    <div class="col-md-3">
                        <label>User Name</label>
                        <input type="text" name="username" class="form-control form-control-sm">
                    </div>

                    <div class="col-md-3">
                        <label>Date</label>
                        <input type="date" name="request_date" class="form-control form-control-sm" required>
                    </div>

                    <div class="col-md-3">
                        <label>Surpreva</label>
                        <select name="surpreva" class="form-select form-select-sm" required>
                            <option value="">Select</option>
                            <?php
                            if ($users) {
                                while($u = mysqli_fetch_assoc($users)) {
                                    echo '<option value="'.$u['id'].'">'.htmlspecialchars($u['username']).'</option>';
                                }
                            }
                            ?>
                        </select>
                    </div>
                </div>

                <div class="table-responsive mb-3">
                    <table class="table table-bordered table-sm">
                        <thead class="table-light">
                        <tr class="text-center">
                            <th>#</th>
                            <th>Product</th>
                            <th>Description</th>
                            <th>Stock</th>
                            <th>Qty</th>
                            <th>Action</th>
                        </tr>
                        </thead>
                        <tbody id="productRows">
                        <tr>
                            <td class="text-center">1</td>
                            <td>
                                <select name="product_id[]" class="form-select form-select-sm product-select" required>
                                    <option value="">Select Product</option>
                                    <?php
                                    mysqli_data_seek($products, 0);
                                    while($p = mysqli_fetch_assoc($products)) {
                                        echo '<option value="'.$p['id'].'"
                                            data-desc="'.htmlspecialchars($p['description']).'"
                                            data-stock="'.$p['stock'].'">'
                                            .htmlspecialchars($p['name']).'
                                        </option>';
                                    }
                                    ?>
                                </select>
                            </td>
                            <td><input type="text" name="description[]" class="form-control form-control-sm desc-field" readonly></td>
                            <td><input type="text" name="stock[]" class="form-control form-control-sm stock-field" readonly></td>
                            <td><input type="number" name="quantity[]" class="form-control form-control-sm" min="1" required></td>
                            <td class="text-center">
                                <button type="button" class="btn btn-danger btn-sm removeRow">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        </tbody>
                    </table>

                    <button type="button" class="btn btn-secondary btn-sm" id="addRow">
                        <i class="fas fa-plus"></i> Add Row
                    </button>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" name="register" class="btn btn-primary">Submit Request</button>
                    <a href="dashboard.php" class="btn btn-secondary">Back</a>
                    <input type="hidden" name="session_user_id" value="<?php echo $session_user_id; ?>">
                </div>

            </form>
        </div>
    </div>
</div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

<script>
// Fill product details
document.addEventListener("change", function(e) {
    if (e.target.className.indexOf("product-select") !== -1) {
        var row = e.target.parentNode.parentNode;
        var opt = e.target.options[e.target.selectedIndex];
        row.querySelector(".desc-field").value = opt.getAttribute("data-desc") || "";
        row.querySelector(".stock-field").value = opt.getAttribute("data-stock") || "";
    }
});

// Add row
document.getElementById("addRow").onclick = function() {
    var tbody = document.getElementById("productRows");
    var rowCount = tbody.rows.length;
    var clone = tbody.rows[0].cloneNode(true);

    clone.cells[0].innerHTML = rowCount + 1;
    clone.querySelector(".product-select").selectedIndex = 0;
    clone.querySelector(".desc-field").value = "";
    clone.querySelector(".stock-field").value = "";
    clone.querySelector("input[name='quantity[]']").value = "";

    tbody.appendChild(clone);
};

// Remove row
document.addEventListener("click", function(e) {
    if (e.target.closest(".removeRow")) {
        var tbody = document.getElementById("productRows");
        if (tbody.rows.length > 1) {
            e.target.closest("tr").remove();
        }
    }
});
</script>

<?php include("menu/footer.php"); ?>
