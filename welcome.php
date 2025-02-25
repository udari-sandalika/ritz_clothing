<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/welcome.css?v=1.1" />
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome - Ritz Training & Development</title>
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
    <main>
        <div class="slideshow-container">
            <div class="slide fade">
                <img src="images/slide1.jpg" alt="Slide 1">
            </div>
            <div class="slide fade">
                <img src="images/slide2.jpg" alt="Slide 2">
            </div>
            <div class="slide fade">
                <img src="images/slide3.jpg" alt="Slide 3">
            </div>
            <div class="slide fade">
                <img src="images/slide4.jpg" alt="Slide 4">
            </div>
                <script src="js/slideshow.js"></script>
        </div>
        <div class="content">
            <h1>We would like to inspire you for the excellence.</h1>
            <a href="login.php" class="btn">Get Started</a>
        </div>
    </main>
    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
