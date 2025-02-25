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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Ritz Training & Development</title>
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="css/contactus.css" />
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

    <section class="contact-us">
        <div class="content">
            <h1><span>CONTACT US</span></h1>
            <p>Please email us your problem in brief with your employee id for this email address 
            <a href="mailto:ritzclothingtd123@gmail.com">ritzclothingtd123@gmail.com</a>. We will respond through email or phone call 
            for your problem as soon as possible.</p>
        </div>
        <div class="image-container">
            <img src="../ritz_clothing/Images/mail.png" alt="About Us Image">
        </div>
    </section>

    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
