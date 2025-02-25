<?php  
// Include database connection
include 'db.php';

// Include PHPMailer library files
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];

    // Check if the email exists in the employee_details table
    $stmt = $connection->prepare("SELECT * FROM employee_details WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Email exists, generate reset token
        $token = bin2hex(random_bytes(50));
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));

        // Insert token into password_resets table
        $stmt = $connection->prepare("INSERT INTO password_resets (email, token, expires_at) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $email, $token, $expiry);
        $stmt->execute();

        // Send reset link via PHPMailer
        $resetLink = "http://localhost/ritz_clothing/reset-pw.php?token=" . $token;
        $subject = "Password Reset Request";
        $message = "Click on the link to reset your password: " . nl2br(htmlspecialchars($resetLink));

        // Create a new PHPMailer instance
        $mail = new PHPMailer(true);

        try {
            // Server settings
            $mail->isSMTP();
            $mail->Host       = 'smtp.gmail.com';
            $mail->SMTPAuth   = true;
            $mail->Username   = 'ritzclothingtd123@gmail.com'; // Replace with your App Password
            $mail->Password   = 'jhwz ksba yvin ypcr';         // Replace with your App Password
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port       = 587;

            // Recipients
            $mail->setFrom('ritzclothingtd123@gmail.com', 'Ritz Training & Development');
            $mail->addAddress($email);

            // Content
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body    = $message;

            // Send the email
            $mail->send();
            echo "<script>alert('A reset link has been sent to your email.'); window.location.href='login.php';</script>";
        } catch (Exception $e) {
            echo "<script>alert('Message could not be sent. Please try again.'); window.location.href='forgot-pw.php';</script>";
        }
    } else {
        echo "<script>alert('No user found with that email.'); window.location.href='forgot-pw.php';</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="css/feedback.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Ritz Training & Development</title>
</head>
<body>
<header>
    <div class="navbar">
        <div class="nav-links">
            <div class="logo">
                <img src="../ritz_clothing/Images/logo.png" alt="Logo">
            </div>
            <div class="heading">RITZ CLOTHING</div>
        </div>
        <!-- Hamburger Icon -->
        <div class="mobileMenu" display="none">
            <div class="hamburger" onclick="toggleMenu()">☰</div>
            <ul class="mobileMenu-links" id="mobileMenu">
                <li class="close-btn" onclick="closeMenu()">✖</li> <!-- Close button -->
                <li><a href="login.php">Login</a></li>
                <li><a href="contactus-L.php">Contact Us</a></li>
            </ul>
        </div>
        
        <!-- Links for desktop -->
         <div class="links">
            <ul class="links">
                <li><a href="login.php">Login</a></li>
                <li><a href="contactus-L.php">Contact Us</a></li>
            </ul>
        </div>
    </div>
</header>

<script>
function toggleMenu() {
    const mobileMenu = document.getElementById('mobileMenu');
    // Toggle the display of the mobile menu
    mobileMenu.style.display = (mobileMenu.style.display === 'flex') ? 'none' : 'flex';
}

function closeMenu() {
    const mobileMenu = document.getElementById('mobileMenu');
    mobileMenu.style.display = 'none'; // Hide the mobile menu
}
</script>

    <div class="form-container">
        <div id="emailForm">
            <h2>Forgot Password</h2>
            <form action="forgot-pw.php" method="POST">
                <label for="email">Enter your registered email address:</label>
                <input type="email" id="email" name="email" required placeholder="example@domain.com">
                <p><button type="submit" class="btn">Send Reset Link</button></p>
            </form>
            <div class="login-link">
                <p>Remembered your password? <a href="login.php"><u>Back to Login</u></a></p>
            </div>
        </div>
    </div>
    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
