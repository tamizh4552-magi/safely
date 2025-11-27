<?php include("menu/header.php"); ?>
<?php include("tools/config/db_connection.php"); ?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Dashboard</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Add Masters</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user me-1"></i> Add New Product (Master)
            </div>

            <div class="card-body">
                <form action="add_user_Masters_process.php" method="post">
                    <div class="row">

                        <!-- Product Name -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" name="product_name" class="form-control" required>
                        </div>

                        <!-- Description -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Description</label>
                            <input type="text" name="description" class="form-control" required>
                        </div>

                        <!-- Quantity -->
                        <div class="col-md-4 mb-3">
                            <label class="form-label">Stock Quantity</label>
                            <input type="number" name="qty" class="form-control" min="0" required>
                        </div>

                        <!-- Buttons -->
                        <div class="col-md-12 mt-3">
                            <button type="submit" name="register" class="btn btn-primary">
                                <i class="fas fa-plus"></i> Register
                            </button>
                            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
                        </div>

                    </div>
                </form>
            </div>
        </div>
    </div>
</main>

<?php include("menu/footer.php"); ?>
