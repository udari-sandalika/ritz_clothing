<?php
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include 'db.php';

$token = ''; 
$email = ''; 

// Check if there's a token from GET request
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['token'])) {
    $token = $_GET['token'];

    // Fetch email and expiry for the token
    $stmt = $connection->prepare("SELECT email, expires_at FROM password_resets WHERE token = ?");
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $email = $row['email'];

        // Check expiration
        $expiresAt = $row['expires_at'];
        if (strtotime($expiresAt) <= time()) {
            echo "<script>alert('This reset link has expired. Please request a new one.'); window.location.href='login.php';</script>";
            exit;
        }
    } else {
        echo "<script>alert('Invalid reset token.'); window.location.href='login.php';</script>";
        exit;
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['token']) && !empty($_POST['token'])) {
        $token = $_POST['token'];  
        $newPassword = $_POST['password'];
        $confirmPassword = $_POST['confirm_password'];

        if ($newPassword === $confirmPassword) {
            // Fetch email from password_resets using the token
            $stmt = $connection->prepare("SELECT email FROM password_resets WHERE token = ?");
            $stmt->bind_param("s", $token);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $row = $result->fetch_assoc();
                $email = $row['email'];

                // Check if the email exists in employee_details
                $stmt = $connection->prepare("SELECT * FROM employee_details WHERE email = ?");
                $stmt->bind_param("s", $email);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($result->num_rows > 0) {
                    // Hash the new password
                    $hashed_password = password_hash($newPassword, PASSWORD_DEFAULT);

                    // Update the password in employee_details
                    $stmt = $connection->prepare("UPDATE employee_details SET password = ? WHERE email = ?");
                    $stmt->bind_param("ss", $hashed_password, $email);
                    
                    if ($stmt->execute()) {
                        // Optionally, delete the reset token from password_resets
                        $stmt = $connection->prepare("DELETE FROM password_resets WHERE token = ?");
                        $stmt->bind_param("s", $token);
                        $stmt->execute();

                        // Show success message and redirect to login page
                        echo "<script>alert('Password updated successfully.'); window.location.href='login.php';</script>";
                        exit;
                    } else {
                        echo "<script>alert('Error updating password. Please try again.'); window.location.href='reset-pw.php?token=$token';</script>";
                    }
                } else {
                    echo "<script>alert('Email does not exist.'); window.location.href='login.php';</script>";
                }
            } else {
                echo "<script>alert('Invalid reset token.'); window.location.href='login.php';</script>";
            }
        } else {
            echo "<script>alert('Passwords do not match!'); window.location.href='reset-pw.php?token=$token';</script>";
        }
    } else {
        echo "<script>alert('No token provided.'); window.location.href='login.php';</script>";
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
    <script>
        // Close forgot-pw.php page and open reset-pw.php in the same tab
        if (window.opener && !window.opener.closed) {
            window.opener.close();
        }
    </script>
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
                <li><a href="contactus.php">Contact Us</a></li>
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

<body>
<!-- Display the form here if the token is valid -->
<?php if (!empty($token) && !empty($email)): ?>
<div class="form-container">
    <div id="resetForm">
        <h2>Reset Password</h2>
        <form action="reset-pw.php?token=<?php echo htmlspecialchars($token); ?>" method="POST">
            <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">
            <label for="password">Enter New Password:</label>
            <input type="password" id="password" name="password" required placeholder="New password">
            
            <label for="confirm_password">Confirm New Password:</label>
            <input type="password" id="confirm_password" name="confirm_password" required placeholder="Confirm password">
            
            <p><button type="submit" class="btn">Reset Password</button></p>
        </form>
    </div>
</div>
<?php endif; ?>
<footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
