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
$sql = "SELECT display_name FROM employee_details WHERE emp_id = '$emp_id'";
$result = mysqli_query($connection, $sql);
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $display_name = $row['display_name'];
} else {
    $display_name = "User";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="css/events.css" />
    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - Ritz Training & Development</title>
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


    <!-- Welcome message after navbar -->
    <div class="welcome-message">
        <h1>Welcome, <?php echo htmlspecialchars($display_name); ?>!</h1>
    </div>

    <div class="training-container">
        <div class="p-training-box">
            <a href="p-training.php">
                <div class="training-content">
                    <h2>Physical Training Sessions</h2>
                </div>
            </a>
        </div>
        <div class="s-training-box">
            <a href="s-training.php">
                <div class="training-content">
                    <h2>Self Training Sessions</h2>
                </div>
            </a>
        </div>
    </div>

    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
