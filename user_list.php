<?php
session_start();
include("tools/config/db_connection.php"); 
include("menu/header.php");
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

/* ===== Role Badges ===== */
.badge-role {
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

.badge-admin {
    background: linear-gradient(135deg, #dc3545, #b02a37);
    color: #fff;
}

.badge-user {
    background: linear-gradient(135deg, #198754, #146c43);
    color: #fff;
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
    <h1 class="mt-4">Users</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item active">User List</li>
    </ol>
    <?php if (isset($_SESSION['success'])) { ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['success']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php 
    unset($_SESSION['success']); 
} ?>

<?php if (isset($_SESSION['error'])) { ?>
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <?php echo $_SESSION['error']; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php 
    unset($_SESSION['error']); 
} ?>


    <div class="card mb-4">
        <div class="card-header bg-primary text-white">
            <i class="fas fa-table me-1"></i> User Table
            <a href="user_register.php" class="float-end btn btn-sm btn-light">Add User</a>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table id="usersTable" class="table align-middle">
                    <thead class="text-center">
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>User ID</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Surpreva</th>
                            <th>Created</th>
                            <th>Updated</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>

<?php
$sql = "
    SELECT u.id, u.username, u.user_id, u.email, u.role, u.surpreva,
           s.username AS surprava_name,
           u.created_at, u.updated_at
    FROM users u
    LEFT JOIN users s ON u.surpreva = s.id
    ORDER BY u.id DESC
";

$result = mysqli_query($conn, $sql);

if(!$result){
    echo "<tr><td colspan='9' class='text-danger text-center'>SQL Error: ".mysqli_error($conn)."</td></tr>";
} else {
    if(mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){

            $surprevaName = !empty($row['surprava_name']) ? $row['surprava_name'] : 'N/A';

            $roleBadge = ($row['role'] === 'admin') 
                ? '<span class="badge-role badge-admin">Admin</span>' 
                : '<span class="badge-role badge-user">User</span>';

            echo "<tr>";
            echo "<td>".htmlspecialchars($row['id'])."</td>";
            echo "<td>".htmlspecialchars($row['username'])."</td>";
            echo "<td>".htmlspecialchars($row['user_id'])."</td>";
            echo "<td>".htmlspecialchars($row['email'])."</td>";
            echo "<td>{$roleBadge}</td>";
            echo "<td>".htmlspecialchars($surprevaName)."</td>";
            echo "<td>".date('d-m-Y', strtotime($row['created_at']))."</td>";
            echo "<td>".date('d-m-Y', strtotime($row['updated_at']))."</td>";


            // ✅ Action Buttons
            echo "<td>
                    <a href='edit_user.php?id={$row['id']}' class='action-btn btn-edit'>Edit</a>
                    <a href='delete_user.php?id={$row['id']}' class='action-btn btn-delete' onclick=\"return confirm('Are you sure you want to delete this user?');\">Delete</a>
                  </td>";

            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='9' class='text-center'>No users found</td></tr>";
    }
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

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css">
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const table = document.getElementById("usersTable");
    if (table) {
        new simpleDatatables.DataTable(table, {
            searchable: true,
            sortable: true,
            fixedHeight: false
        });
    }
});
</script>
