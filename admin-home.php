<?php
require_once 'db.php';

$emp_id = $initials = $fullName = $nic = $gender = $dob = $email = $contactNo = $address = $branch = $startDate = $password = $display_name = "";
$errorMessage = "";

// Process the form when submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $emp_id = $_POST["emp_id"];
    $initials = $_POST["initials"];
    $fullName = $_POST["fullName"];
    $nic = $_POST["nic"];
    $gender = $_POST["gender"];
    $dob = $_POST["dob"];
    $email = $_POST["email"];
    $contactNo = $_POST["contactNo"];
    $address = $_POST["address"];
    $branch = $_POST["branch"];
    $startDate = $_POST["startDate"];
    $password = $_POST["password"];
    $display_name = $_POST["display_name"];

    // Check for empty fields
    if (empty($emp_id) || empty($initials) || empty($fullName) || empty($nic) || empty($gender) || empty($dob) || empty($email) || empty($contactNo) || empty($address) || 
        empty($branch) || empty($startDate) || empty($password) || empty($display_name)) {
        $errorMessage = "All fields are required.";
    } else {
        // Hash the password before storing it
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        
        // Insert into the database with hashed password
        $stmt = $connection->prepare("INSERT INTO employee_details (emp_id, initials, fullName, nic, gender, dob, email, contactNo, address, branch, startDate, password, display_name) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssssssss", $emp_id, $initials, $fullName, $nic, $gender, $dob, $email, $contactNo, $address, $branch, $startDate, $hashed_password, $display_name);

        if ($stmt->execute()) {
            header("Location: admin-user-view.php");
            exit();
        } else {
            $errorMessage = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

$connection->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/admin-home.css">
    <link rel="stylesheet" href="css/login.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Ritz Training & Development</title>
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
        <ul class="links">
            <li><a href="#">Home</a></li>
            <li class="user-logout"><a href="logout.php">Logout</a></li>
        </ul>
    </div>
</header>

<div class="container">
    <!-- Sidebar -->
    <div class="sidebar">
    <ul>
        <li><a href="#">Add New Employee</a></li>
        <li><a href="admin-user-view.php">View Employee Details</a></li>

        <!-- Dropdown for Physical Trainings -->
        <li>
            <a href="#" class="dropdown-toggle" data-target="physicalDropdown">Physical Trainings <i class="fa fa-caret-down"></i></a>
            <ul id="physicalDropdown" class="dropdown-content">
                <li><a href="admin-p-add.php">Add New</a></li>
                <li><a href="admin-p-view.php">Current Playlist</a></li>
                <li><a href="admin-feedback-view.php">Feedback</a></li>
                <li><a href="admin-p-register.php">Registered Details</a></li>
            </ul>
        </li>

        <!-- Dropdown for Self Trainings -->
        <li>
            <a href="#" class="dropdown-toggle" data-target="selfDropdown">Self Trainings <i class="fa fa-caret-down"></i></a>
            <ul id="selfDropdown" class="dropdown-content">
                <li><a href="admin-s-add.php">Add New</a></li>
                <li><a href="admin-s-view.php">Current Playlist</a></li>
                <li><a href="admin-progress-view.php">Progress</a></li>
            </ul>
        </li>

    </ul>
    </div>

    <!-- Form Container -->
    <div class="form-container">
        <h1>Employee Registration Form</h1>
        <form action="" method="POST" onreset="resetForm()">
            <div class="form-group">
                <label for="emp_id">Employee ID</label>
                <input type="text" id="emp_id" name="emp_id" value="<?php echo htmlspecialchars($emp_id); ?>" required>
            </div>
            <div class="form-group">
                <label for="initials">Name with Initials</label>
                <input type="text" id="initials" name="initials" value="<?php echo htmlspecialchars($initials); ?>" required>
            </div>
            <div class="form-group">
                <label for="fullName">Full Name</label>
                <input type="text" id="fullName" name="fullName" value="<?php echo htmlspecialchars($fullName); ?>" required>
            </div>
            <div class="form-group">
                <label for="nic">NIC</label>
                <input type="text" id="nic" name="nic" value="<?php echo htmlspecialchars($nic); ?>" required>
            </div>
            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male" <?php echo $gender == "Male" ? "selected" : ""; ?>>Male</option>
                    <option value="Female" <?php echo $gender == "Female" ? "selected" : ""; ?>>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" id="dob" name="dob" value="<?php echo htmlspecialchars($dob); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($email); ?>" required>
            </div>
            <div class="form-group">
                <label for="contactNo">Contact No.</label>
                <input type="text" id="contactNo" name="contactNo" value="<?php echo htmlspecialchars($contactNo); ?>" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" value="<?php echo htmlspecialchars($address); ?>" required>
            </div>
            <div class="form-group">
                <label for="branch">Branch</label>
                <input type="text" id="branch" name="branch" value="<?php echo htmlspecialchars($branch); ?>" required>
            </div>
            <div class="form-group">
                <label for="startDate">Start Date</label>
                <input type="date" id="startDate" name="startDate" value="<?php echo htmlspecialchars($startDate); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <div class="form-group">
                <label for="display_name">Display Name</label>
                <input type="text" id="display_name" name="display_name" value="<?php echo htmlspecialchars($display_name); ?>" required>
            </div>
            <div class="submit-btn">
                <input type="submit" value="Submit Details">
                <input type="reset" value="Clear Details">
            </div>
        </form>
    </div>
</div>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get all dropdown toggle elements
        const dropdownToggles = document.querySelectorAll('.dropdown-toggle');

        // Add click event listener to each toggle
        dropdownToggles.forEach(function(toggle) {
            toggle.addEventListener('click', function(e) {
                e.preventDefault(); // Prevent default link behavior

                // Get the target dropdown menu
                const targetDropdown = document.getElementById(toggle.dataset.target);

                // Toggle the display of the dropdown menu
                if (targetDropdown.classList.contains('show')) {
                    targetDropdown.classList.remove('show');
                } else {
                    targetDropdown.classList.add('show');
                }
            });
        });
    });
</script>
</body>
</html>
