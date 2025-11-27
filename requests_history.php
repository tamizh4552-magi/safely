<?php
session_start();
include("tools/config/db_connection.php");
include("menu/header.php");
?>

<style>
body {
    background-color: #f1f4f7;
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
}

.card {
    border-radius: 16px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.08);
    border: none;
}

#requestsTable {
    border-collapse: separate;
    border-spacing: 0;
    border-radius: 12px;
    overflow: hidden;
}

#requestsTable thead {
    background: #111827;
    color: #fff;
}

#requestsTable thead th {
    padding: 14px;
    font-size: 13px;
    text-transform: uppercase;
    text-align: center;
}

#requestsTable td {
    padding: 12px;
    font-size: 14px;
    text-align: center;
    border-top: 1px solid #eee;
}

.badge-status {
    padding: 5px 12px;
    border-radius: 15px;
    font-size: 12px;
    font-weight: 600;
}

.badge-pending { background: #ffc107; color: #000; }
.badge-approved { background: #198754; color: #fff; }
.badge-rejected { background: #dc3545; color: #fff; }

.btn-view {
    background: #0d6efd;
    color: white;
    padding: 6px 10px;
    border-radius: 8px;
    text-decoration: none;
    display: inline-block;
    margin: 2px;
}
</style>

<main>
<div class="container-fluid px-4">
    <h1 class="mt-4">Requests List</h1>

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

    <div class="card">
        <div class="card-header bg-primary text-white">
            Request History
            <a href="add_requests.php" class="btn btn-sm btn-light float-end">New Request</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="requestsTable" class="table table-bordered">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>User ID</th>
                            <th>Request Date</th>
                            <th>Surpreva</th>
                            <th>Status</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php
                    $sql = "
                        SELECT 
                            r.*, 
                            u.username AS surpreva_name,
                            cu.username AS created_by_name
                        FROM requests r
                        LEFT JOIN users u ON r.surpreva = u.id
                        LEFT JOIN users cu ON r.created_by = cu.id
                        ORDER BY r.id DESC
                    ";
                    $res = mysqli_query($conn, $sql);

                    if($res && mysqli_num_rows($res) > 0) {
                        while($row = mysqli_fetch_assoc($res)) {

                            $id            = (int)$row['id'];
                            $name          = htmlspecialchars($row['name']);
                            $request_date  = $row['request_date'];
                            $created_at    = $row['created_at'];

                            $created_by_name = isset($row['created_by_name']) ? htmlspecialchars($row['created_by_name']) : '-';
                            $surpreva_name   = isset($row['surpreva_name']) ? htmlspecialchars($row['surpreva_name']) : '-';

                            $isprint = (int)$row['isprint'];

                            if($isprint == 1) {
                                $statusText = '<span class="badge-status badge-approved">Approved</span>';
                            } elseif($isprint == 2) {
                                $statusText = '<span class="badge-status badge-rejected">Rejected</span>';
                            } else {
                                $statusText = '<span class="badge-status badge-pending">Pending</span>';
                            }
                    ?>
                    <tr>
                        <td><?php echo $id; ?></td>
                        <td><?php echo $name; ?></td>
                        <td><?php echo $created_by_name; ?></td>
                        <td><?php echo $request_date; ?></td>
                        <td><?php echo $surpreva_name; ?></td>
                        <td><?php echo $statusText; ?></td>
                        <td><?php echo $created_at; ?></td>
                        <td>

                            <a href="view_request.php?id=<?php echo $id; ?>" class="btn-view">View</a>

                            <?php if($isprint == 0) { ?>
                            <!-- Approve -->
                            <form method="post" action="approved1.php" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <button type="submit" class="btn-view" style="background:green;"
                                    onclick="return confirm('Approve this request?')">
                                    Approve
                                </button>
                            </form>

                            <!-- Reject -->
                            <form method="post" action="rejected.php" style="display:inline;">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <button type="submit" class="btn-view" style="background:red;"
                                    onclick="return confirm('Reject this request?')">
                                    Reject
                                </button>
                            </form>
                            <?php } else { ?>
                                <span style="font-size:12px; color:#888;">Action completed</span>
                            <?php } ?>

                        </td>
                    </tr>

                    <?php
                        }
                    } else {
                        echo "<tr><td colspan='8'>No records found</td></tr>";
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

<!-- DataTables JS -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
$(document).ready(function(){
    $('#requestsTable').DataTable();
});
</script>
