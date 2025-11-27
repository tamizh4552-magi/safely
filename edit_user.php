<?php
session_start();
include("tools/config/db_connection.php");
include("menu/header.php");

if (!isset($_GET['id'])) {
    die("Invalid User ID");
}

$id = (int)$_GET['id'];

// Fetch user data
$user = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM users WHERE id = $id"));

if (!$user) {
    die("User not found");
}

// Handle update form
if (isset($_POST['update'])) {

    $username  = mysqli_real_escape_string($conn, $_POST['username']);
    $user_id   = mysqli_real_escape_string($conn, $_POST['user_id']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $role      = mysqli_real_escape_string($conn, $_POST['role']);
    $surpreva  = mysqli_real_escape_string($conn, $_POST['surpreva']);

    $sql = "UPDATE users SET 
                username='$username',
                user_id='$user_id',
                email='$email',
                role='$role',
                surpreva='$surpreva',
                updated_at=NOW()
            WHERE id=$id";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('User updated successfully'); window.location='user_list.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Error: ".mysqli_error($conn)."</div>";
    }
}
?>

<main>
<div class="container-fluid px-4">
    <h1 class="mt-4">Edit User</h1>

    <div class="card mt-4">
        <div class="card-body">

            <form method="POST">

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" class="form-control"
                               value="<?= htmlspecialchars($user['username']); ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">User ID</label>
                        <input type="text" name="user_id" class="form-control"
                               value="<?= htmlspecialchars($user['user_id']); ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control"
                               value="<?= htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" class="form-control" required>
                            <option value="admin" <?= ($user['role']=='admin')?'selected':''; ?>>Admin</option>
                            <option value="user" <?= ($user['role']=='user')?'selected':''; ?>>User</option>
                        </select>
                    </div>

                    <!-- ✅ Surpreva Dropdown -->
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Surpreva</label>
                        <select name="surpreva" class="form-control">
                            <option value="">Select Surpreva</option>
                            <?php
                            $users = mysqli_query($conn, "SELECT id, username FROM users ORDER BY username ASC");
                            while ($s = mysqli_fetch_assoc($users)) {
                                $selected = ($s['id'] == $user['surpreva']) ? 'selected' : '';
                                echo "<option value='{$s['id']}' $selected>{$s['username']}</option>";
                            }
                            ?>
                        </select>
                    </div>

                </div>

                <button type="submit" name="update" class="btn btn-primary">Update User</button>
                <a href="user_list.php" class="btn btn-secondary">Back</a>

            </form>

        </div>
    </div>

</div>
</main>

<?php include("menu/footer.php"); ?>
