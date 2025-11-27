<?php
session_start();
include("tools/config/db_connection.php"); // Your MySQLi connection

if(isset($_POST['username'], $_POST['password'])){
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Prepare statement to prevent SQL injection
    if($stmt = $conn->prepare("SELECT id, user_id, username, password, role FROM users WHERE user_id=? LIMIT 1")){
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if($result->num_rows === 1){
            $user = $result->fetch_assoc();

            // Plain text password check
            if($password === $user['password']){
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['username']; // for navbar
                $_SESSION['username'] = $user['user_id'];
                $_SESSION['role'] = $user['role'];

                header("Location: Dashboard.php");
                exit;
            } else {
                $_SESSION['error'] = "Invalid password!";
                header("Location: index.php");
                exit;
            }
        } else {
            $_SESSION['error'] = "User not found!";
            header("Location: index.php");
            exit;
        }

        $stmt->close();
    } else {
        $_SESSION['error'] = "Database error!";
        header("Location: index.php");
        exit;
    }
} else {
    $_SESSION['error'] = "Please enter username and password!";
    header("Location: index.php");
    exit;
}
?>
