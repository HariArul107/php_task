<?php
session_start();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_POST['otp_input'] == $_SESSION['otp']) {

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;

        $mail->Username   = $_SESSION['from_email'];
        $mail->Password   = "zxzhabpbthhgkqqn";

        $mail->SMTPSecure = 'tls';
        $mail->Port       = 587;

        $mail->setFrom($_SESSION['from_email'], 'Verified User');
        $mail->addAddress($_SESSION['to_email']);

        
        // attach saved file
        if (isset($_SESSION['file_path'])) {
            $mail->addAttachment($_SESSION['file_path']);
        }

        $mail->isHTML(true);
        $mail->Subject = "Verified Email";
        $mail->Body    = "<h1>This the heading</h1> <br>
        <h3>content for body:{$_SESSION['message']}</h3> <br>
        <p> The following attachement is sent to you for verification purposes. </p>
        ";

        $mail->send();
        echo '<style> h2 { text-align: center;color: #4a90e2;font-family: Arial, sans-serif;font-size: 28px;font-weight: bold;margin-top: 50px;background: #e6f0fa;padding: 20px;border-radius: 10px;box-shadow: 0 4px 12px rgba(0,0,0,0.1);}</style>';
        echo "<h2>Email Sent Successfully after OTP verification!</h2>";
        // remove temp data
        session_destroy();
    } catch (Exception $e) {
        echo "Final Email Error: {$mail->ErrorInfo}";
    }
} else {
    echo "Invalid OTP!";
}
