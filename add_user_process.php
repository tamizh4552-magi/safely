<?php
session_start();
include("tools/config/db_connection.php");
include("PHPMailer/config_file.php"); // SMTP config

// PHPMailer includes
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';
require_once 'PHPMailer/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

if(isset($_POST['register'])) {

    $username  = mysqli_real_escape_string($conn, $_POST['username']);
    $user_id   = mysqli_real_escape_string($conn, $_POST['user_id']);
    $email     = mysqli_real_escape_string($conn, $_POST['email']);
    $password  = $_POST['password']; // plain text
    $role      = mysqli_real_escape_string($conn, $_POST['role']);
    $surpreva  = mysqli_real_escape_string($conn, $_POST['surpreva']);

    // Password (plain text)
    $hashed_password = $password;

    // Check duplicate username or email using prepared statement
    $check_stmt = $conn->prepare("SELECT id FROM users WHERE username=? OR email=?");
    $check_stmt->bind_param("ss", $username, $email);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    if($check_result->num_rows > 0){
        $_SESSION['error'] = "Username or Email already exists.";
        header("Location: User_list.php");
        exit;
    }

    // Insert user using prepared statement
    $stmt = $conn->prepare("INSERT INTO users (username, user_id, email, password, role, surpreva) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $username, $user_id, $email, $hashed_password, $role, $surpreva);

    if($stmt->execute()) {

        // Send Email via PHPMailer
        $mail = new PHPMailer(true);
        try {
            $mail->isSMTP();
            $mail->Host       = SMTP_HOST;
            $mail->SMTPAuth   = true;
            $mail->Username   = SMTP_USER;
            $mail->Password   = SMTP_PASS;
            $mail->SMTPSecure = SMTP_SECURE;
            $mail->Port       = SMTP_PORT;

            $mail->setFrom(FROM_EMAIL, FROM_NAME);
            $mail->addAddress($email, $username);

            $mail->isHTML(true);
            $mail->Subject = 'Account Created Successfully';
            $mail->Body = "
                <h3>Welcome, $username</h3>
                <p>Your account has been created successfully.</p>
                <p><strong>User ID:</strong> $user_id</p>
                <p><strong>Role:</strong> $role</p>
                <p>Login here: <a href='".SITE_URL."'>".SITE_URL."</a></p>
            ";

            $mail->send();
            $_SESSION['success'] = "User added successfully and email sent.";

        } catch (Exception $e) {
            $_SESSION['success'] = "User added successfully, but email sending failed.";
        }

        header("Location: User_list.php");
        exit;

    } else {
        $_SESSION['error'] = "Something went wrong.";
        header("Location: User_list.php");
        exit;
    }
}
?>
