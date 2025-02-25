<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';
require_once 'db.php'; // Make sure your database connection is correct

if (isset($_GET['p_session_id']) && isset($_GET['session_name'])) {
    $p_session_id = $_GET['p_session_id'];
    $session_name = $_GET['session_name'];

    // Fetch registered users for the session from the `register` table
    $query = "SELECT email FROM register WHERE p_session_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param('s', $p_session_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $emails = [];
    while ($row = $result->fetch_assoc()) {
        $emails[] = $row['email']; // Collecting all emails into an array
    }

    // Check if we have any emails to send
    if (count($emails) > 0) {
        // Prepare PHPMailer
        $mail = new PHPMailer(true);
        try {
            // SMTP server configuration
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'ritzclothingtd123@gmail.com'; // Replace with your App Password
            $mail->Password   = 'jhwz ksba yvin ypcr';     // App password generated for your Gmail account
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Email sender settings
            $mail->setFrom('ritzclothingtd123@gmail.com', 'Ritz Training & Development'); // Set your sender email and name
            $mail->isHTML(true); // Set email format to HTML
            $mail->Subject = 'Session Cancellation Notice';

            // Loop through all the emails and send the cancellation notice
            foreach ($emails as $email) {
                $mail->addAddress($email);  // Add recipient email

                // The email body
                $mail->Body = "Dear participant, <br><br>Due to unforeseen circumstances, the training session '<strong>$session_name</strong>' has been canceled. We apologize for any inconvenience caused.<br><br>Best regards,<br>Ritz Training & Development";

                // Send the email
                $mail->send();

                // Clear the recipient list for the next iteration
                $mail->clearAddresses(); 
            }

            // Success message
            echo "<script>alert('Cancellation emails sent successfully.'); window.location.href = 'admin-p-view.php';</script>";
        } catch (Exception $e) {
            echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
        }
    } else {
        echo "<script>alert('No registered users found for this session.'); window.location.href = 'admin-p-register.php';</script>";
    }

    $stmt->close();
}

$connection->close();

?>
