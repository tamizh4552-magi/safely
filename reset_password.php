<?php
session_start();
include("tools/config/db_connection.php");
include("password.php"); // Your custom password handler

// Redirect if token is missing
if (!isset($_GET['token']) || empty($_GET['token'])) {
    die("Invalid reset request.");
}

$token = mysqli_real_escape_string($conn, $_GET['token']);

// Fetch user by token
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE reset_token = ?");
mysqli_stmt_bind_param($stmt, "s", $token);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

if (!$user) {
    die("Invalid or expired reset token.");
}

// Handle form submission
if (isset($_POST['reset_password'])) {

    $new_password = trim($_POST['new_password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (strlen($new_password) < 6) {
        $error = "Password must be at least 6 characters.";
    } elseif ($new_password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {

        // Hash new password
        $hashed_password = SimplePassword::hash($new_password);

        // Update password and remove token
        $update = mysqli_prepare($conn, "UPDATE users SET password = ?, reset_token = NULL WHERE id = ?");
        mysqli_stmt_bind_param($update, "si", $hashed_password, $user['id']);

        if (mysqli_stmt_execute($update)) {
            $_SESSION['success'] = "Password reset successful. Please login.";
            header("Location: login.php");
            exit();
        } else {
            $error = "Failed to update password.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Reset Password</title>
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-5">

            <div class="card shadow-sm p-4">
                <h4 class="mb-3 text-center">Reset Password</h4>

                <?php if (isset($error)) { ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php } ?>

                <form method="post">
                    <div class="mb-3">
                        <label>New Password</label>
                        <input type="password" name="new_password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label>Confirm Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>

                    <button type="submit" name="reset_password" class="btn btn-primary w-100">
                        Reset Password
                    </button>
                </form>

            </div>

        </div>
    </div>
</div>

</body>
</html>
