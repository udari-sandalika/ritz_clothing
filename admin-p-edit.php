<?php
session_start();
include 'db.php'; // Include your database connection file

// Get the session ID from the query parameter
$p_session_id = isset($_GET['id']) ? $_GET['id'] : '';

// Fetch the session details from the database
$sql = "SELECT * FROM p_training WHERE p_session_id = '$p_session_id'";
$result = mysqli_query($connection, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $title = $row['title'];
    $description = $row['description'];
    $activities = $row['activities'];
    $date = $row['date'];
    $time = $row['time'];
    $venue = $row['venue'];
} else {
    echo "No record found!";
    exit();
}

// Check if the form has been submitted to update the session
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = mysqli_real_escape_string($connection, $_POST['title']);
    $description = mysqli_real_escape_string($connection, $_POST['description']);
    $activities = mysqli_real_escape_string($connection, $_POST['activities']);
    $date = mysqli_real_escape_string($connection, $_POST['date']);
    $time = mysqli_real_escape_string($connection, $_POST['time']);
    $venue = mysqli_real_escape_string($connection, $_POST['venue']);

    // Update the session in the database
    $sql = "UPDATE p_training 
            SET title='$title', description='$description', activities='$activities', date='$date', time='$time', venue='$venue' 
            WHERE p_session_id = '$p_session_id'";

    if (mysqli_query($connection, $sql)) {
        // Redirect back to the main page after successful update
        header("Location: admin-p-view.php");
        exit();
    } else {
        $error = "Error: " . $sql . "<br>" . mysqli_error($connection);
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
    <link rel="stylesheet" href="css/admin-form.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Physical Training Sessions</title>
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
    <h1>Edit <br> Physical Training Session</h1>
    <div class="container">
        <?php if (!empty($error)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form action="admin-p-edit.php?id=<?php echo $p_session_id; ?>" method="POST">
            <div class="form-group">
                <label for="p_session_id">Session ID:</label>
                <input type="text" name="p_session_id" value="<?php echo $p_session_id; ?>" disabled>
            </div>
            <div class="form-group">
                <label for="title">Session Title:</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($title); ?>" required>
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" required><?php echo htmlspecialchars($description); ?></textarea>
            </div>

            <div class="form-group">
                <label for="activities">Activities:</label>
                <textarea id="activities" name="activities" required><?php echo htmlspecialchars($activities); ?></textarea>
            </div>

            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" id="date" name="date" value="<?php echo htmlspecialchars($date); ?>" required>
            </div>

            <div class="form-group">
                <label for="time">Time:</label>
                <input type="time" id="time" name="time" value="<?php echo htmlspecialchars($time); ?>" required>
            </div>

            <div class="form-group">
                <label for="venue">Venue:</label>
                <input type="text" id="venue" name="venue" value="<?php echo htmlspecialchars($venue); ?>" required>
            </div>

            <div class="submit-btn">
                <input type="submit" value="Save Changes">
                <input type="reset" value="Clear Changes">
            </div>
        </form>
    </div>
</body>
</html>
