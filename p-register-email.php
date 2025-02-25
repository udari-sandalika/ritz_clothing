<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require_once 'db.php'; // Ensure your database connection is correct

function sendRegistrationEmail($email, $display_name, $p_session_id, $session_name, $session_date, $venue) {
    $mail = new PHPMailer(true);

    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Gmail SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'ritzclothingtd123@gmail.com'; // Your Gmail email address
        $mail->Password   = 'jhwz ksba yvin ypcr'; // Your App Password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;

        // Recipients
        $mail->setFrom('ritzclothingtd123@gmail.com', 'Ritz Training & Development'); // Sender email and name
        $mail->addAddress($email, $display_name); // Add recipient

        // Content
        $mail->isHTML(true);
        $mail->Subject = 'Registration Successful for Training Session';
        $mail->Body    = "
            <h1>Dear $display_name,</h1>
            <p>You have successfully registered for the training session.</p>
            <p><strong>Session ID:</strong> $p_session_id</p>
            <p><strong>Session Name:</strong> $session_name</p>
            <p><strong>Date:</strong> $session_date</p>
            <p><strong>Venue:</strong> $venue</p>
            <br>
            <p>We look forward to your participation!</p>
            <p>Best Regards,<br>Ritz Training and Development</p>";

        // Send the email
        $mail->send();
        return true; // Indicate success
    } catch (Exception $e) {
        // If email sending fails, return false and log the error
        error_log("Mailer Error: {$mail->ErrorInfo}"); // Log error for debugging
        return false; // Indicate failure
    }
}
?>
