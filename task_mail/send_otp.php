<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

$_SESSION['from_email'] = $_POST['from_email'];
$_SESSION['to_email']   = $_POST['to_email'];
$_SESSION['message']    = $_POST['message'];

// Save file temporarily
if ($_FILES['uploadfile']['error'] == 0) {
    $tempFile = 'temp/' . $_FILES['uploadfile']['name'];
    move_uploaded_file($_FILES['uploadfile']['tmp_name'], $tempFile);
    $_SESSION['file_path'] = $tempFile;
}

// Generate OTP
$otp = rand(1000, 9999);
$_SESSION['otp'] = $otp;

// Send OTP email
$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';
    $mail->SMTPAuth   = true;

    $mail->Username   = $_SESSION['from_email'];
    $mail->Password   = "zxzhabpbthhgkqqn";

    $mail->SMTPSecure = 'tls';
    $mail->Port       = 587;

    $mail->setFrom($_SESSION['from_email'], "OTP Verification");
    $mail->addAddress($_SESSION['from_email']);

    $mail->isHTML(true);
    $mail->Subject = "Your OTP Code";
    $mail->Body = "<h3>Your OTP is: <b>$otp</b></h3>";

    $mail->send();
    // echo "OTP sent!<br><br>";
} catch (Exception $e) {
    echo "OTP Error: {$mail->ErrorInfo}";
}
?>

<style>
    .otp-box {
        width: 300px;
        margin: 80px auto;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        background: white;
        text-align: center;
        font-family: Arial, sans-serif;
    }

    .otp-box label {
        font-size: 18px;
        font-weight: bold;
        display: block;
        margin-bottom: 15px;
    }

    .otp-box input {
        width: 90%;
        padding: 12px;
        border: 2px solid #ddd;
        border-radius: 8px;
        font-size: 16px;
        outline: none;
        transition: 0.2s;
    }

    .otp-box input:focus {
        border-color: #4a90e2;
    }

    .otp-box button {
        margin-top: 15px;
        width: 100%;
        padding: 12px;
        background: #4a90e2;
        color: white;
        border: none;
        border-radius: 8px;
        font-size: 16px;
        cursor: pointer;
        transition: 0.3s;
    }

    .otp-box button:hover {
        background: #357ABD;
    }
</style>

<div class="otp-box">
    <form action="verify_otp.php" method="POST">
        <label>Enter OTP</label>
        <input type="text" name="otp_input" placeholder="Enter your OTP" required>
        <button type="submit">Verify OTP</button>
    </form>
</div>
?>