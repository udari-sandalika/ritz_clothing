<?php
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}

$emp_id = $_SESSION['login_user'];

// Fetch display name from the database
$sql = "SELECT display_name FROM employee_details WHERE emp_id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("s", $emp_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $row = $result->fetch_assoc()) {
    $display_name = htmlspecialchars($row['display_name']);
} else {
    $display_name = "User";
}

// Get feedback submission status from the URL
$status = isset($_GET['status']) ? $_GET['status'] : 'success';

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="css/feedback.css?v=1.0" />
    <title>Feedback Form - Ritz Training & Development</title>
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
                <li><a href="events.php">Home</a></li>
                <li><a href="contactus.php">Contact Us</a></li>
                <li class="profile">
                    <a href="#"><i class="fas fa-user"></i><span class="display_name"><?php echo htmlspecialchars($display_name);?></span></a>
                    <ul class="dropdown">
                        <li><a href="profile.php">Profile</a></li>
                        <li class="user-logout"><a href="logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
        
        <!-- Links for desktop -->
         <div class="links">
            <ul class="links">
                <li><a href="events.php">Home</a></li>
                <li><a href="contactus.php">Contact Us</a></li>
                <li class="profile">
                    <a href="#"><i class="fas fa-user"></i><span class="display_name"><?php echo htmlspecialchars($display_name);?></span></a>
                    <ul class="dropdown">
                        <li><a href="profile.php">Profile</a></li>
                        <li class="user-logout"><a href="logout.php">Logout</a></li>
                    </ul>
                </li>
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
        <div class="thank-you-msg">
            <?php if ($status === 'success'): ?>
                <h2>Thank you for your response!</h2>
                <p>Your feedback has been submitted successfully.</p>
            <?php else: ?>
                <h2>Submission Failed!</h2>
                <p>Your feedback was not submitted. Please try again later.</p>
            <?php endif; ?>
        </div>
        <div class="back-home">
            <p><a href="events.php">Go back to Home</a></p>
        </div>
    </div>
    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
