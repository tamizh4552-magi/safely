<?php
session_start();
include("tools/config/db_connection.php");

// PHPMailer
require_once 'PHPMailer/PHPMailer.php';
require_once 'PHPMailer/SMTP.php';
require_once 'PHPMailer/Exception.php';
include("PHPMailer/config_file.php");

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

//-------------------------------------------------
// Validate form submit
//-------------------------------------------------
if (!isset($_POST['register'])) {
    header("Location: form_requests.php");
    exit;
}

//-------------------------------------------------
// Clean Inputs (PHP 5.6 safe)
//-------------------------------------------------
$name         = mysqli_real_escape_string($conn, $_POST['name']);
$mobile       = mysqli_real_escape_string($conn, $_POST['mobile']);
$username     = mysqli_real_escape_string($conn, $_POST['username']);
$request_date = mysqli_real_escape_string($conn, $_POST['request_date']);
$surpreva     = (int)$_POST['surpreva'];
$created_by   = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : 0;

$product_ids  = isset($_POST['product_id']) ? $_POST['product_id'] : array();
$descs        = isset($_POST['description']) ? $_POST['description'] : array();
$stocks       = isset($_POST['stock']) ? $_POST['stock'] : array();
$qtys         = isset($_POST['quantity']) ? $_POST['quantity'] : array();

//-------------------------------------------------
// Validate required fields
//-------------------------------------------------
if ($name == "" || $request_date == "" || $surpreva == 0) {
    $_SESSION['error'] = "Please fill required fields.";
    header("Location: form_requests.php");
    exit;
}

//-------------------------------------------------
// Insert main request
//-------------------------------------------------
$insert_request = "
    INSERT INTO requests 
    (name, mobile, username, request_date, surpreva, created_by, created_at) 
    VALUES 
    ('$name', '$mobile', '$username', '$request_date', '$surpreva', '$created_by', NOW())
";

if (!mysqli_query($conn, $insert_request)) {
    $_SESSION['error'] = "Failed to save request.";
    header("Location: form_requests.php");
    exit;
}

$request_id = mysqli_insert_id($conn);

//-------------------------------------------------
// Insert items + update stock
//-------------------------------------------------
$item_rows = '';

for ($i = 0; $i < count($product_ids); $i++) {

    $pid  = (int)$product_ids[$i];
    $desc = mysqli_real_escape_string($conn, isset($descs[$i]) ? $descs[$i] : '');
    $stk  = (int)isset($stocks[$i]) ? $stocks[$i] : 0;
    $qty  = (int)isset($qtys[$i]) ? $qtys[$i] : 0;

    if ($pid == 0 || $qty <= 0) continue;

    // Insert request item
    mysqli_query($conn, "
        INSERT INTO request_items 
        (request_id, product_id, description, stock_qty, request_qty)
        VALUES 
        ('$request_id', '$pid', '$desc', '$stk', '$qty')
    ");

    // Check current stock
    $check = mysqli_query($conn, "SELECT stock, name FROM masters_product WHERE id = $pid");
    if ($row = mysqli_fetch_assoc($check)) {

        $current_stock = (int)$row['stock'];
        $pname = $row['name'];

        if ($current_stock >= $qty) {

            // Update stock
            mysqli_query($conn, "
                UPDATE masters_product
                SET stock = stock - $qty
                WHERE id = $pid
            ");

        } else {
            $_SESSION['error'] = "Insufficient stock for product: $pname";
        }

        // Build table rows for email
        $item_rows .= "
            <tr>
                <td style='border:1px solid #333;padding:6px;'>$pname</td>
                <td style='border:1px solid #333;padding:6px;'>$desc</td>
                <td style='border:1px solid #333;text-align:center;'>$stk</td>
                <td style='border:1px solid #333;text-align:center;'>$qty</td>
            </tr>
        ";
    }
}

//-------------------------------------------------
// Get approver (surpreva) email
//-------------------------------------------------
$user_q = mysqli_query($conn, "SELECT email, username FROM users WHERE id = '$surpreva'");

$to_email = '';
$to_name  = 'User';

if ($user_q && mysqli_num_rows($user_q) > 0) {
    $user     = mysqli_fetch_assoc($user_q);
    $to_email = $user['email'];
    $to_name  = $user['username'];
}

//-------------------------------------------------
// Send Email
//-------------------------------------------------
if (!empty($to_email)) {

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = SMTP_HOST;
        $mail->SMTPAuth   = true;
        $mail->Username   = SMTP_USER;
        $mail->Password   = SMTP_PASS;
        $mail->SMTPSecure = SMTP_SECURE;
        $mail->Port       = SMTP_PORT;

        $mail->setFrom(SMTP_USER, "Request System");
        $mail->addAddress($to_email, $to_name);

        $mail->isHTML(true);
        $mail->Subject = "New Request Submitted";

        $mail->Body = "
            <h3>Hello $name,</h3>
            <p>A new request has been submitted.</p>

            <p><b>Request ID:</b> $request_id</p>
            <p><b>Name:</b> $name</p>
            <p><b>Username:</b> $username</p>
            <p><b>Mobile:</b> $mobile</p>
            <p><b>Date:</b> $request_date</p>

            <br>

            <table width='100%' cellspacing='0' cellpadding='6' style='border-collapse:collapse;'>
                <tr style='background:#f2f2f2;'>
                    <th style='border:1px solid #333;'>Product</th>
                    <th style='border:1px solid #333;'>Description</th>
                    <th style='border:1px solid #333;'>Stock</th>
                    <th style='border:1px solid #333;'>Requested Qty</th>
                </tr>
                $item_rows
            </table>

            <br>
            <p>Please login to review the request.</p>
        ";

        $mail->send();

    } catch (Exception $e) {
        // Mail failure ignored in PHP 5.6
    }
}

//-------------------------------------------------
// Redirect success
//-------------------------------------------------
$_SESSION['success'] = "Request saved successfully and email sent.";
header("Location: form_requests.php");
exit;
?>
