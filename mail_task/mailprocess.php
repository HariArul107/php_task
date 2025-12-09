<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $from = $_POST['from_email'];
    $to = $_POST['to_email'];
    $message = $_POST['message'];
    $subject = "Message from PHP Mail";

    // If installed using composer

    $mail = new PHPMailer(true);

    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';      // SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = $from; // Gmail address
        $mail->Password   = 'zxzhabpbthhgkqqn';   // App Password (not real Gmail password)
        $mail->SMTPSecure = 'tls';                 // Encryption
        $mail->Port       = 587;

        //Recipients
        $mail->setFrom($from, 'HARI');
        $mail->addAddress($to);
        

        //Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = "<h3>This is a test SMTP mail sent using PHPMailer $message </h3>";
        $mail->AltBody = 'Plain text version of the email';

        $mail->send();
        echo 'Email sent successfully!';
    } catch (Exception $e) {
        echo "Email sending failed. Error: {$mail->ErrorInfo}";
    }
}
?>