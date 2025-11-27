<?php
session_start();
include("tools/config/db_connection.php");

/* =========================
   VALIDATE ID
========================= */
if (!isset($_GET['id']) || $_GET['id'] == '') {
    $_SESSION['error'] = "Invalid Product ID.";
    header("Location: Masters_product_list.php");
    exit;
}

$id = intval($_GET['id']);

/* =========================
   FETCH PRODUCT
========================= */
$sql = "SELECT * FROM masters_product WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Query Failed: " . mysqli_error($conn));
}

if (mysqli_num_rows($result) == 0) {
     $_SESSION['error'] = "Product not found.";
    header("Location: Masters_product_list.php");
    exit;
}

$product = mysqli_fetch_assoc($result);

/* =========================
   UPDATE LOGIC (RUN THIS BEFORE UI OUTPUT)
========================= */
if (isset($_POST['update'])) {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);
    $stock = intval($_POST['stock']);

    if ($name == '' || $description == '') {
        $error = "All fields are required";
    } else {

        $name = mysqli_real_escape_string($conn, $name);
        $description = mysqli_real_escape_string($conn, $description);

        $update_sql = "UPDATE masters_product 
                       SET name = '$name',
                           description = '$description',
                           stock = $stock
                       WHERE id = $id";

        if (mysqli_query($conn, $update_sql)) {
            $_SESSION['success'] = "Product updated successfully.";
            header("Location: Masters_product_list.php");
            exit;
        } else {
            $error = "Update failed: " . mysqli_error($conn);
        }
    }
}

/* =========================
   NOW LOAD UI FILES
========================= */
include("menu/header.php");
?>

<div class="container-fluid px-4 mt-4">
    <h2>Edit Product</h2>

    <?php if (isset($error)) { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <div class="card p-4 mt-3">
        <form method="post">

            <div class="mb-3">
                <label class="form-label">Product Name</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       required
                       value="<?php echo htmlspecialchars($product['name']); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" required><?php echo htmlspecialchars($product['description']); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Stock</label>
                <input type="number"
                       name="stock"
                       class="form-control"
                       min="0"
                       required
                       value="<?php echo htmlspecialchars($product['stock']); ?>">
            </div>

            <button type="submit" name="update" class="btn btn-primary">
                <i class="fas fa-save"></i> Update Product
            </button>
            <a href="Masters_product_list.php" class="btn btn-secondary">Cancel</a>

        </form>
    </div>
</div>

<?php include("menu/footer.php"); ?>
