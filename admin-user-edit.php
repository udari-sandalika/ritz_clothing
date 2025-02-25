<?php
require_once 'db.php';

$emp_id = $_GET['id'] ?? '';
$errorMessage = '';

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

    if (empty($emp_id) || empty($initials) || empty($fullName) || empty($nic) || empty($gender) || empty($dob) || empty($email) || empty($contactNo) || empty($address) || 
        empty($branch) || empty($startDate) || empty($display_name)) {
        $errorMessage = "All fields are required";
    } else {
        // Check if a new password is provided
        if (!empty($password)) {
            // Hash the password
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
        } else {
            // Keep the existing password hash if no new password is provided
            $hashedPassword = $employee['password'];
        }

        // Update the database record
        $stmt = $connection->prepare("UPDATE employee_details SET initials = ?, fullName = ?, nic = ?, gender = ?, dob = ?, email = ?, contactNo = ?, address = ?, branch = ?, startDate = ?, password = ?, display_name = ? WHERE emp_id = ?");
        $stmt->bind_param("sssssssssssss", $initials, $fullName, $nic, $gender, $dob, $email, $contactNo, $address, $branch, $startDate, $hashedPassword, $display_name, $emp_id);

        if ($stmt->execute()) {
            header("Location: admin-user-view.php");
            exit();
        } else {
            $errorMessage = "Error: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Fetch the current details of the employee
$stmt = $connection->prepare("SELECT * FROM employee_details WHERE emp_id = ?");
$stmt->bind_param("s", $emp_id);
$stmt->execute();
$result = $stmt->get_result();
$employee = $result->fetch_assoc();
$stmt->close();

$connection->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="css/admin-form.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Ritz Training & Development</title>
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
                <li><a href="admin-home.php">Home</a></li>
                <li class="user-logout"><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </header>
<div class="h1">
    <h1>Edit Employee Details</h1>
</div>
<div class="container">
        <?php if ($errorMessage): ?>
            <div class="error"><?= htmlspecialchars($errorMessage); ?></div>
        <?php endif; ?>
        <form action="" method="POST">
            <input type="hidden" name="emp_id" value="<?= htmlspecialchars($employee['emp_id']); ?>">
            <div class="form-group">
                <label for="initials">Name with initials</label>
                <input type="text" id="initials" name="initials" value="<?= htmlspecialchars($employee['initials']); ?>" required>
            </div>
            <div class="form-group">
                <label for="fullName">Full Name</label>
                <input type="text" id="fullName" name="fullName" value="<?= htmlspecialchars($employee['fullName']); ?>" required>
            </div>
            <div class="form-group">
                <label for="nic">NIC</label>
                <input type="text" id="nic" name="nic" value="<?= htmlspecialchars($employee['nic']); ?>" required>
            </div>
            <div class="form-group">
                <label for="gender">Gender</label>
                <select id="gender" name="gender" required>
                    <option value="">Select Gender</option>
                    <option value="Male" <?= $employee['gender'] == 'Male' ? 'selected' : ''; ?>>Male</option>
                    <option value="Female" <?= $employee['gender'] == 'Female' ? 'selected' : ''; ?>>Female</option>
                </select>
            </div>
            <div class="form-group">
                <label for="dob">Date of Birth</label>
                <input type="date" id="dob" name="dob" value="<?= htmlspecialchars($employee['dob']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($employee['email']); ?>" required>
            </div>
            <div class="form-group">
                <label for="contactNo">Contact No.</label>
                <input type="text" id="contactNo" name="contactNo" value="<?= htmlspecialchars($employee['contactNo']); ?>" required>
            </div>
            <div class="form-group">
                <label for="address">Address</label>
                <input type="text" id="address" name="address" value="<?= htmlspecialchars($employee['address']); ?>" required>
            </div>
            <div class="form-group">
                <label for="branch">Branch</label>
                <input type="text" id="branch" name="branch" value="<?= htmlspecialchars($employee['branch']); ?>" required>
            </div>
            <div class="form-group">
                <label for="startDate">Start Date</label>
                <input type="date" id="startDate" name="startDate" value="<?= htmlspecialchars($employee['startDate']); ?>" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" value="<?= htmlspecialchars($employee['password']); ?>" required>
            </div>
            <div class="form-group">
                <label for="display_name">Display Name</label>
                <input type="text" id="display_name" name="display_name" value="<?= htmlspecialchars($employee['display_name']); ?>" required>
            </div>
            <div class="submit-btn">
                <input type="submit" value="Save Changes">
                <input type="reset" value="Cancel Changes">
            </div>
        </form>
    </div>
</body>
</html>
