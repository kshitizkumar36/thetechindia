<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Include PHPMailer files manually
require 'mail/vendor/class.phpmailer.php';
require 'mail/vendor/class.smtp.php'; // Adjust the path to match your directory structure

if (isset($_POST['send_email'])) {
    $mail = new PHPMailer(true); // Enable exception handling

    try {
        // Enable verbose debug output
        $mail->SMTPDebug = 2; // Debug levels: 0 = off, 2 = detailed debug output
        $mail->Debugoutput = function ($str, $level) {
            echo "Debug: {$str}<br>";
        };

        // SMTP server configuration
        $mail->isSMTP();
        $mail->Host       = 'smtp.hostinger.com';        // SMTP server
        $mail->SMTPAuth   = true;                       // Enable SMTP authentication
        $mail->Username   = 'kshitiz@thetechindia.in';  // SMTP username
        $mail->Password   = 'KshitizAwantika@123';      // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Enable TLS encryption
        $mail->Port       = 587;                        // SMTP port

        // Sender and recipient details
        $mail->setFrom('kshitiz@thetechindia.in', 'The Tech India'); // Sender email
        $mail->addAddress('kshitiz.ranchi@gmail.com', 'Kshitiz Kumar'); // Recipient email

        // Email content
        $mail->isHTML(true);                           // Set email format to HTML
        $mail->Subject = 'Password Reset Request';     // Email subject
        $mail->Body    = "
        <html>
        <head>
            <title>Password Reset Request</title>
        </head>
        <body>
            <p>Hi,</p>
            <p>You requested to reset your password. Please click the link below to reset it:</p>
            <a href='https://yourdomain.com/reset_password?token=your_token'>Reset Password</a>
            <p>If you did not request this, please ignore this email.</p>
        </body>
        </html>
        ";

        // Send email
        $mail->send();
        echo "Password Reset Email Sent Successfully!";
    } catch (Exception $e) {
        echo "Email could not be sent. Error: {$mail->ErrorInfo}";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Send Password Reset Email</title>
</head>
<body>
    <form method="POST" action="mail1.php">
        <button type="submit" name="send_email">Send Password Reset Email</button>
    </form>
</body>
</html>
