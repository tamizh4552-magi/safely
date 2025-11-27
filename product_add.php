<?php
session_start();
include("menu/header.php");
include("tools/config/db_connection.php");

// Fetch products
$products = mysqli_query($conn, "SELECT id, name, description, stock FROM masters_product WHERE 1 ORDER BY name ASC");
?>

<main>
<div class="container-fluid px-4">
    <h1 class="mt-4">Add Stock / GRN</h1>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-box me-1"></i> Register New Stock
        </div>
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
        <div class="card-body">
            <form action="add_product_process.php" method="post">

                <!-- Header Fields -->
                <div class="row mb-3">
                    <div class="col-md-3">
                        <label>Invoice No</label>
                        <input type="text" name="invoice_no" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>Invoice Date</label>
                        <input type="date" name="invoice_date" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <label>PO No</label>
                        <input type="text" name="po_no" class="form-control">
                    </div>
                    <div class="col-md-3">
                        <label>PO Date</label>
                        <input type="date" name="po_date" class="form-control">
                    </div>
                </div>

                <!-- Product Table -->
                <div class="table-responsive">
                    <table class="table table-bordered" id="productTable">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Product</th>
                                <th>Description</th>
                                <th>Current Stock</th>
                                <th>Received Qty</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td class="row-index">1</td>

                            <td>
                                <select name="product_id[]" class="form-control product-select" required>
                                    <option value="">-- Select Product --</option>
                                    <?php while($p = mysqli_fetch_assoc($products)) { ?>
                                        <option value="<?php echo $p['id']; ?>"
                                            data-desc="<?php echo htmlspecialchars($p['description']); ?>"
                                            data-stock="<?php echo $p['stock']; ?>">
                                            <?php echo htmlspecialchars($p['name']); ?>
                                        </option>
                                    <?php } ?>
                                </select>
                            </td>

                            <td>
                                <input type="text" name="description[]" class="form-control desc" readonly>
                            </td>

                            <td>
                                <input type="number" name="current_stock[]" class="form-control stock" readonly>
                            </td>

                            <td>
                                <input type="number" name="received_qty[]" class="form-control" min="1" required>
                            </td>

                            <td>
                                <button type="button" class="btn btn-danger btn-sm remove-row">X</button>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Buttons -->
                <button type="button" class="btn btn-secondary mb-3" id="addRowBtn">
                    <i class="fas fa-plus"></i> Add Row
                </button>

                <br>

                <button type="submit" name="register" class="btn btn-primary mt-2">
                    <i class="fas fa-save"></i> Save Stock
                </button>
                <a href="dashboard.php" class="btn btn-secondary mt-2">Back</a>
            </form>
        </div>
    </div>
</div>
</main>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>

<script>
$(document).ready(function(){

    // Auto fill product data
    $(document).on('change', '.product-select', function(){
        var row = $(this).closest('tr');
        var desc = $(this).find(':selected').data('desc');
        var stock = $(this).find(':selected').data('stock');

        row.find('.desc').val(desc);
        row.find('.stock').val(stock);
    });

    // Add Row
    $('#addRowBtn').click(function(){
        var rowCount = $('#productTable tbody tr').length + 1;
        var newRow = `
            <tr>
                <td class="row-index">`+rowCount+`</td>
                <td>
                    <select name="product_id[]" class="form-control product-select" required>
                        <option value="">-- Select Product --</option>
                        <?php 
                        mysqli_data_seek($products, 0);
                        while($p = mysqli_fetch_assoc($products)) { ?>
                            <option value="<?php echo $p['id']; ?>"
                                data-desc="<?php echo htmlspecialchars($p['description']); ?>"
                                data-stock="<?php echo $p['stock']; ?>">
                                <?php echo htmlspecialchars($p['name']); ?>
                            </option>
                        <?php } ?>
                    </select>
                </td>
                <td><input type="text" name="description[]" class="form-control desc" readonly></td>
                <td><input type="number" name="current_stock[]" class="form-control stock" readonly></td>
                <td><input type="number" name="received_qty[]" class="form-control" min="1" required></td>
                <td><button type="button" class="btn btn-danger btn-sm remove-row">X</button></td>
            </tr>`;
        $('#productTable tbody').append(newRow);
    });

    // Remove Row
    $(document).on('click','.remove-row', function(){
        $(this).closest('tr').remove();
        updateRowNumbers();
    });

    function updateRowNumbers(){
        $('#productTable tbody tr').each(function(index){
            $(this).find('.row-index').text(index+1);
        });
    }
});
</script>

<?php include("menu/footer.php"); ?>
