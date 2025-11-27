<?php include("menu/header.php"); ?>
<?php include("tools/config/db_connection.php"); ?>

<main>
    <div class="container-fluid px-4">
        <h1 class="mt-4">Dashboard</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Add User</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-user me-1"></i> Register New User
            </div>

            <div class="card-body">
                <form action="add_user_process.php" method="post">
                    <div class="row">

                        <!-- User Name -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">User Name</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <!-- User ID -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">User ID</label>
                            <input type="text" name="user_id" class="form-control" required>
                        </div>

                        <!-- User Email -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <!-- Surpreva Dropdown -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Surpreva</label>
                            <select class="form-control" name="surpreva" required>
                                <option value="">Select Surpreva</option>

                                <?php
                                $sql = mysqli_query($conn, "SELECT id, username FROM users ORDER BY username ASC");

                                while($row = mysqli_fetch_assoc($sql)) {
                                    echo '<option value="'.$row['id'].'">'.$row['username'].'</option>';
                                }
                                ?>

                            </select>
                        </div>

                        <!-- Role -->
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Role</label>
                            <select name="role" class="form-select" required>
                                <option value="">Select Role</option>
                                <option value="admin">Admin</option>
                                <option value="user">User</option>
                                <option value="emp">EMP</option>
                            </select>
                        </div>

                        <!-- Buttons -->
                        <div class="col-md-12">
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
