<?php
$server = "smtp.example.com"; // SMTP server
$port = 587;                  // Usually 587 for TLS, 465 for SSL
$username = $_POST['from_email'];
$password = "";

$to = $_POST['to_email'];
$subject = "Test SMTP Mail";
$message = $_POST['message'];
$from = $_POST['from_email'];

// Open socket connection
$connection = fsockopen($server, $port, $errno, $errstr, 10);

if(!$connection){
    echo "Failed to connect: $errstr ($errno)";
} else {
    fgets($connection); // Read server response

    fwrite($connection, "EHLO $server\r\n");
    fgets($connection);

    fwrite($connection, "AUTH LOGIN\r\n");
    fgets($connection);
    
    fwrite($connection, base64_encode($username) . "\r\n");
    fgets($connection);
    
    fwrite($connection, base64_encode($password) . "\r\n");
    fgets($connection);

    fwrite($connection, "MAIL FROM:<$from>\r\n");
    fgets($connection);
    
    fwrite($connection, "RCPT TO:<$to>\r\n");
    fgets($connection);
    
    fwrite($connection, "DATA\r\n");
    fgets($connection);
    
    fwrite($connection, "Subject: $subject\r\n");
    fwrite($connection, "From: $from\r\n");
    fwrite($connection, "\r\n$message\r\n.\r\n");
    fgets($connection);
    
    fwrite($connection, "QUIT\r\n");
    fclose($connection);

    echo "Email sent via SMTP!";
}
?>
