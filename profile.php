<?php
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}

$emp_id = $_SESSION['login_user'];
$error_message = '';
$success_message = '';

// Fetch user details from the database
$query = "SELECT * FROM employee_details WHERE emp_id = '$emp_id'";
$result = mysqli_query($connection, $query);
$user = mysqli_fetch_assoc($result);

// Fetch display name from the database
$display_name = isset($user['display_name']) ? $user['display_name'] : "User";
$gender = isset($user['gender']) ? $user['gender'] : "male"; // Default to male if gender is not available

// Set default image based on gender
$default_profile_image = ($gender === 'Female') ? 'female_user.png' : 'male_user.png';
$profile_image = isset($user['profile_image']) && !empty($user['profile_image']) ? "uploads/" . $user['profile_image'] : "images/" . $default_profile_image;
$uploads_dir = 'uploads/';
if (!is_dir($uploads_dir)) {
    mkdir($uploads_dir, 0755, true);
}

$response = ['success' => false, 'message' => ''];

// Handle image upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if the upload input was submitted
    if (isset($_FILES['upload_input'])) {
        $upload_dir = 'uploads/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }

        // Replace slashes in emp_id with dashes for the new file name
        $sanitized_emp_id = str_replace('/', '-', $emp_id);
        $image_file_type = strtolower(pathinfo($_FILES['upload_input']['name'], PATHINFO_EXTENSION));
        $new_file_name = $sanitized_emp_id . '.' . $image_file_type;
        $target_file = $upload_dir . $new_file_name;

        // Validate file type
        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($image_file_type, $allowed_types)) {
            // Move the uploaded file
            if (move_uploaded_file($_FILES['upload_input']['tmp_name'], $target_file)) {
                // Update the user's profile image in the database
                $update_query = "UPDATE employee_details SET profile_image = ? WHERE emp_id = ?";
                $stmt = mysqli_prepare($connection, $update_query);
                mysqli_stmt_bind_param($stmt, 'ss', $new_file_name, $emp_id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
                
                // Update the profile image variable to show the new image
                $profile_image = $upload_dir . $new_file_name; // Update to the newly uploaded image
                $success_message = "Image uploaded successfully!";
            } else {
                $error_message = "Error uploading file.";
            }
        } else {
            $error_message = "Invalid file type. Only JPG, JPEG, PNG & GIF files are allowed.";
        }
    }

// Check if the remove button was clicked
if (isset($_POST['remove_image'])) {
    // Get the current profile image from the database
    $select_query = "SELECT profile_image FROM employee_details WHERE emp_id = ?";
    $stmt = mysqli_prepare($connection, $select_query);
    mysqli_stmt_bind_param($stmt, 's', $emp_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $current_image);
    mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);
    
    // If there is a current image, delete it from the server
    if ($current_image && file_exists("uploads/" . $current_image)) { // Corrected path
        unlink("uploads/" . $current_image); // Remove the image file
    }

    // Update the database to remove the image
    $update_query = "UPDATE employee_details SET profile_image = NULL WHERE emp_id = ?";
    $stmt = mysqli_prepare($connection, $update_query);
    mysqli_stmt_bind_param($stmt, 's', $emp_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    
    // Set the profile image to the default based on gender
    $profile_image = "images/" . $default_profile_image; // Ensure this points to the correct default image path
    $success_message = "Image removed successfully!";
}
}

// Handle display name update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['display_name'])) {
    $new_display_name = $_POST['display_name'];

    // Update display name in the database
    $update_display_name_query = "UPDATE employee_details SET display_name = ? WHERE emp_id = ?";
    $stmt = mysqli_prepare($connection, $update_display_name_query);
    mysqli_stmt_bind_param($stmt, 'ss', $new_display_name, $emp_id);

    if (mysqli_stmt_execute($stmt)) {
        // Set a success message and refresh to show the new name
        $_SESSION['success_message'] = "Display name updated successfully!";
        header("Location: profile.php");
        exit;
    } else {
        $error_message = "Error updating display name.";
    }

    mysqli_stmt_close($stmt);
}

// Handle password update and log out
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['current_password'], $_POST['new_password'], $_POST['confirm_password'])) {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];
    $confirm_password = $_POST['confirm_password'];

    if ($new_password !== $confirm_password) {
        $error_message = "New password and confirm password do not match.";
    } else {
        // Fetch current password from the database
        $password_query = "SELECT password FROM employee_details WHERE emp_id = ?";
        $stmt = mysqli_prepare($connection, $password_query);
        mysqli_stmt_bind_param($stmt, 's', $emp_id);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $stored_password);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        // Verify current password
        if (password_verify($current_password, $stored_password)) {
            // Hash the new password and update it in the database
            $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);
            $update_password_query = "UPDATE employee_details SET password = ? WHERE emp_id = ?";
            $stmt = mysqli_prepare($connection, $update_password_query);
            mysqli_stmt_bind_param($stmt, 'ss', $hashed_new_password, $emp_id);

            if (mysqli_stmt_execute($stmt)) {
                // Logout after password change
                session_unset();
                session_destroy();
                header("Location: login.php");
                exit;
            } else {
                $error_message = "Error updating password.";
            }

            mysqli_stmt_close($stmt);
        } else {
            $error_message = "Current password is incorrect.";
        }
    }
}

// Fetch physical training sessions
$sessions_query = "SELECT p_session_id, title, date FROM p_training";
$sessions_result = mysqli_query($connection, $sessions_query);
$sessions = mysqli_fetch_all($sessions_result, MYSQLI_ASSOC);

// Prepare the statement to fetch participated sessions for the user
$participated_sessions_query = "SELECT p_session_id FROM feedback WHERE emp_id = ? AND p_session_id = ? AND DATE(created_at) = ?";
$stmt = mysqli_prepare($connection, $participated_sessions_query);

// Initialize an array to store the participated sessions
$participated_sessions = [];

// Loop through each session and check if the user has participated
foreach ($sessions as $session) {
    $p_session_id = $session['p_session_id'];
    $session_date = $session['date'];

    // Bind the parameters (emp_id, p_session_id, and date)
    mysqli_stmt_bind_param($stmt, 'sss', $emp_id, $p_session_id, $session_date);

    // Execute the statement
    mysqli_stmt_execute($stmt);

    // Store the result
    $result = mysqli_stmt_get_result($stmt);

    // If a row exists, it means the user has participated in this session
    if (mysqli_num_rows($result) > 0) {
        $participated_sessions[] = $p_session_id;
    }
}

// Close the statement
mysqli_stmt_close($stmt);

// Fetch self-learning sessions
$self_learning_sessions_query = "SELECT * FROM s_training";
$self_learning_sessions_result = mysqli_query($connection, $self_learning_sessions_query);

// Check if the query was successful
if ($self_learning_sessions_result) {
    $s_training_sessions = mysqli_fetch_all($self_learning_sessions_result, MYSQLI_ASSOC);
} else {
    $s_training_sessions = []; // Initialize as an empty array if there's an error
}

// Fetch quiz results for the user
$quiz_results_query = "SELECT s_session_id, percentage FROM quiz_results WHERE emp_id = '$emp_id'";
$quiz_results_result = mysqli_query($connection, $quiz_results_query);
$quiz_results = [];
while ($row = mysqli_fetch_assoc($quiz_results_result)) {
    $quiz_results[$row['s_session_id']] = $row['percentage'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"
          integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A=="
          crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/profile.css?v=1.1" />
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <title>User Account - Ritz Training & Development</title>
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
 
    <div class="container">
        <!-- User Details Section -->
        <section class="user-details">
            <h2>My Details</h2>
            <div class="user-details-wrapper">
            <div class="profile-picture">
                <img src="<?php echo htmlspecialchars($profile_image); ?>" alt="User Image" id="profile-img">
                <span class="display_name"><?php echo htmlspecialchars($display_name); ?></span>
                <!-- Upload Form -->
                <form action="" method="post" enctype="multipart/form-data">
                    <div class="button-container">
                        <input type="hidden" name="MAX_FILE_SIZE" value="41943040"> <!-- Max file size -->
                        <input type="file" name="upload_input" id="fileUpload" class="upload-input" accept="image/*">
                        <label for="fileUpload" class="upload-label">Upload Image</label>
                        <button type="submit" class="save-btn">Save</button>
                    </div>
                </form>
                <!-- Remove Image Form -->
                <form action="" method="post">
                    <button type="submit" name="remove_image" class="remove-btn">Remove Profile Picture</button>
                </form>
            </div>
                <form method="POST" action="">
                    <label>Employee ID:</label>
                    <input type="text" value="<?= htmlspecialchars($user['emp_id']); ?>" readonly>

                    <label>Name with initials:</label>
                    <input type="text" value="<?= htmlspecialchars($user['initials']); ?>" readonly>

                    <label>NIC:</label>
                    <input type="text" value="<?= htmlspecialchars($user['nic']); ?>" readonly>

                    <label>Email:</label>
                    <input type="email" value="<?= htmlspecialchars($user['email']); ?>" readonly>

                    <label>Telephone Number:</label>
                    <input type="tel" value="<?= htmlspecialchars($user['contactNo']); ?>" readonly>

                    <label>Branch:</label>
                    <input type="text" value="<?= htmlspecialchars($user['branch']); ?>" readonly>

                    <div class="display-name-container">
                        <label>Display Name:</label>
                        <div class="input-edit-wrapper">
                            <input type="text" name="display_name" value="<?= htmlspecialchars($user['display_name'] ?: $user['initials']); ?>" class="display-name-input" readonly>
                            <button type="button" class="edit-btn" onclick="enableEdit(this)">Edit</button>
                            <button type="submit" class="save-btn" style="display: none;">Save</button>
                        </div>
                    </div>
                </form>
            </div>
        </section>

        <!-- Change Password Section -->
        <section class="change-password">
            <button class="dropdown-btn">
                <h2>Change Password <i class="fas fa-chevron-down"></i></h2>
            </button>
            <div class="dropdown-content">
                <form method="POST" action="">
                    <label>Current Password:</label>
                    <input type="password" name="current_password" required>

                    <label>New Password:</label>
                    <input type="password" name="new_password" required>

                    <label>Confirm Password:</label>
                    <input type="password" name="confirm_password" required>

                    <button type="submit" class="save-btn">Save</button>
                </form>
            </div>
        </section>

        <!-- Progress Participation Section -->
        <section class="progress-participation">
            <button class="dropdown-btn">
                <h2>Progress - Participation of Events<i class="fas fa-chevron-down"></i></h2>
            </button>
            <div class="dropdown-content">
                
                <div class="progress-section">
                    <button class="dropdown-btn">
                        <h2>Physical Learning Sessions<i class="fas fa-chevron-down"></i></h2>
                    </button>
                    <div class="dropdown-content">
                        <div class="training-sessions-list">
                            <?php if (empty($sessions)): ?>
                                <p>No training sessions available at the moment.</p>
                            <?php else: ?>
                                <ul>
                                    <?php foreach ($sessions as $session): ?>
                                        <li>
                                        <?php if (!in_array($session['p_session_id'], $participated_sessions)): ?>
                                            <a href="p-training.php?p_session_id=<?= urlencode($session['p_session_id']); ?>" class="link">
                                                <?= htmlspecialchars($session['title']); ?> - <?= htmlspecialchars($session['date']); ?>
                                            </a>
                                        <?php else: ?>
                                            <?= htmlspecialchars($session['title']); ?> - <?= htmlspecialchars($session['date']); ?> <span class="tick">✔</span>
                                        <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="progress-section">
                    <button class="dropdown-btn">
                        <h2>Self Learning Sessions<i class="fas fa-chevron-down"></i></h2>
                    </button>
                    <div class="dropdown-content">
                        <div class="training-sessions-list">
                            <?php if (empty($self_learning_sessions_result)): ?>
                                <p>No training sessions available at the moment.</p>
                            <?php else: ?>
                                <ul>
                                    <?php foreach ($s_training_sessions as $session): ?>
                                        <li>
                                            <?php 
                                            $session_id = $session['s_session_id'];
                                            if (!isset($quiz_results[$session_id])): ?>
                                                <a href="s-training.php?s_session_id=<?= urlencode($session_id); ?>"class="link">
                                                    <?= htmlspecialchars($session['session_name']); ?>
                                                </a>
                                            <?php else: ?>
                                                <?= htmlspecialchars($session['session_name']); ?>
                                                <span class="tick"><?php echo htmlspecialchars($quiz_results[$session_id]); ?>%</span>
                                            <?php endif; ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    <script src="js/profile.js"></script>
    <script src="js/alert.js"></script>

    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>