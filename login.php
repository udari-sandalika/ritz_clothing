<?php 
session_start();
include 'db.php'; // This includes your database connection

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if user login
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = mysqli_real_escape_string($connection, $_POST['username']);
        $password = mysqli_real_escape_string($connection, $_POST['password']);

        // Fetch user information from the database
        $query = "SELECT * FROM employee_details WHERE emp_id = '$username'";
        $result = mysqli_query($connection, $query);

        if (mysqli_num_rows($result) == 1) {
            $user = mysqli_fetch_assoc($result);
            $stored_password = $user['password'];

            // Use password_verify to check hashed password
            if (password_verify($password, $stored_password)) {
                // User login successful
                $_SESSION['login_user'] = $username;
                header("location: events.php"); // Redirect to user dashboard
                exit();
            } else {
                // Invalid password
                $error_message = "Invalid password";
            }
        } else {
            // Invalid username
            $error_message = "Invalid username";
        }
    } elseif (isset($_POST['admin_username']) && isset($_POST['admin_password'])) {
        // Admin login logic (similar to user login)
        $admin_username = mysqli_real_escape_string($connection, $_POST['admin_username']);
        $admin_password = mysqli_real_escape_string($connection, $_POST['admin_password']);

        $query = "SELECT * FROM admin WHERE admin_id='$admin_username'";
        $result = mysqli_query($connection, $query);

        if (mysqli_num_rows($result) == 1) {
            $admin = mysqli_fetch_assoc($result);
            $stored_password = $admin['admin_password'];

            // Use password_verify to check hashed password
            if (password_verify($admin_password, $stored_password)) {
                // Admin login successful
                $_SESSION['admin_user'] = $admin_username;
                header("location: admin-home.php"); // Redirect to admin dashboard
                exit();
            } else {
                $error_message = "Invalid password";
            }
        } else {
            $error_message = "Invalid username";
        }
    }

    mysqli_close($connection);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/login.css?v=1.1">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Ritz Training & Development</title>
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

    <!-- Overlay for disabling interaction -->
    <div id="overlay"></div>

    <!-- Error Message Container -->
    <?php if ($error_message): ?>
        <div class="alert-message error-message">
            <span class="alert-text"><?php echo htmlspecialchars($error_message); ?></span>
            <button class="close-btn" onclick="closeAlert()">×</button>
        </div>
    <?php endif; ?>

    <!-- Success Message Container -->
    <?php if ($success_message): ?>
        <div class="alert-message success-message">
            <span class="alert-text"><?php echo htmlspecialchars($success_message); ?></span>
            <button class="close-btn" onclick="closeAlert()">×</button>
        </div>
    <?php endif; ?>

    <div class="login-box">
        <div class="tab-container">
            <div class="tabs">
                <button class="tab-link active" onclick="openTab(event, 'UserLogin')">User Login</button>
                <button class="tab-link" onclick="openTab(event, 'AdminLogin')">Admin Login</button>
            </div>

            <div id="UserLogin" class="tab-content active">
                <h2>User Login</h2>
                <form action="login.php" method="POST">
                    <div class="user-box">
                        <i class="fas fa-user"></i>
                        <input type="text" name="username" required="">
                        <label>Username</label>
                    </div>
                    <div class="user-box">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="password" required="">
                        <label>Password</label>
                    </div>
                    <button type="submit" class="btn">Login</button>
                </form>
                <a href="forgot-pw.php" class="forgot-link">Forgot Password?</a>
            </div>

            <div id="AdminLogin" class="tab-content">
                <h2>Admin Login</h2>
                <form action="login.php" method="POST">
                    <div class="user-box">
                        <i class="fas fa-user"></i>
                        <input type="text" name="admin_username" required="">
                        <label>Admin Username</label>
                    </div>
                    <div class="user-box">
                        <i class="fas fa-lock"></i>
                        <input type="password" name="admin_password" required="">
                        <label>Admin Password</label>
                    </div>
                    <button type="submit" class="btn">Login</button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openTab(evt, tabName) {
            var i, tabcontent, tablinks;

            // Hide all tab contents
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }

            // Remove active class from all tab buttons
            tablinks = document.getElementsByClassName("tab-link");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }

            // Show the current tab, and add an "active" class to the button that opened the tab
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        // Default open UserLogin on page load
        document.getElementById("UserLogin").style.display = "block";
    </script>
    <script src="js/alert.js"></script>

    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>

