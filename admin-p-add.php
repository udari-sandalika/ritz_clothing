<?php
session_start();
include 'db.php'; // Include your database connection file

// Check if the form has been submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $p_session_id = mysqli_real_escape_string($connection, $_POST['p_session_id']);
    $title = mysqli_real_escape_string($connection, $_POST['title']);
    $description = mysqli_real_escape_string($connection, $_POST['description']);
    $activities = mysqli_real_escape_string($connection, $_POST['activities']);
    $date = mysqli_real_escape_string($connection, $_POST['date']);
    $time = mysqli_real_escape_string($connection, $_POST['time']);
    $venue = mysqli_real_escape_string($connection, $_POST['venue']);

    // Check if all required fields are filled
    if (!empty($p_session_id) && !empty($title) && !empty($description) && !empty($activities) && !empty($date) && !empty($time) && !empty($venue)) {
        // Insert the data into the training table
        $sql = "INSERT INTO p_training (p_session_id, title, description, activities, date, time, venue)
                VALUES ('$p_session_id', '$title', '$description', '$activities', '$date', '$time', '$venue')";

        if (mysqli_query($connection, $sql)) {
            // Redirect back to the main page after successful insertion
            header("Location: admin-p-view.php");
            exit();
        } else {
            $error = "Error: " . $sql . "<br>" . mysqli_error($connection);
        }
    } else {
        $error = "All fields are required.";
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
    <link rel="stylesheet" href="css/admin-form.css?v=1.1" />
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
    <h1>Add New <br> Physical Training Session</h1>
    <div class="container">
        <!-- Show error message if there's an error -->
        <?php if (!empty($error)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <!-- Training session form -->
        <form action="admin-p-add.php" method="POST">
            <div class="form-group">
                <label for="p_session_id">Session ID:</label>
                <input type="text" id="p_session_id" name="p_session_id" required>
            </div>

            <div class="form-group">
                <label for="title">Session Title:</label>
                <input type="text" id="title" name="title" required>
            </div>

            <div class="form-group">
                <label for="description">Description:</label>
                <textarea id="description" name="description" required></textarea>
            </div>

            <div class="form-group">
                <label for="activities">Activities:</label>
                <textarea id="activities" name="activities" required onkeydown="addBulletPoint(event)"></textarea>
            </div>

            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" id="date" name="date" required>
            </div>

            <div class="form-group">
                <label for="time">Time:</label>
                <input type="time" id="time" name="time" required>
            </div>

            <div class="form-group">
                <label for="venue">Venue:</label>
                <input type="text" id="venue" name="venue" required>
            </div>

            <div class="submit-btn">
                <input type="submit" value="Submit Details">
                <input type="reset" value="Clear Details">
            </div>
        </form>
    </div>

    <script>
        function addBulletPoint(event) {
            const textarea = event.target;

            // Check if the "Enter" key was pressed
            if (event.key === "Enter") {
                event.preventDefault(); // Prevent the default new line behavior

                // Get the current value of the textarea and add a new line with a bullet point
                const currentText = textarea.value;
                textarea.value = currentText + "\n• "; // Add a new line with a bullet point
            }
        }
    </script>
</body>
</html>

