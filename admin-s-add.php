<?php  
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and validate input
    $s_session_id = trim($_POST['s_session_id']);
    $session_name = trim($_POST['session_name']);
    $preview_title = trim($_POST['preview_title']);
    $preview_description = trim($_POST['preview_description']);
    $preview_content = trim($_POST['preview_content']);
    $video_url = trim($_POST['video_url']);

    // Check if all required fields are filled
    if (!empty($s_session_id) && !empty($session_name) && !empty($preview_title) && !empty($preview_description) && !empty($preview_content) && !empty($video_url)) {
        // Use prepared statement to prevent SQL injection
        $sql = "INSERT INTO s_training (s_session_id, session_name, preview_title, preview_description, preview_content, video_url) 
                VALUES (?, ?, ?, ?, ?, ?)";

        if ($stmt = $connection->prepare($sql)) {
            // Bind parameters (s = string)
            $stmt->bind_param("ssssss", $s_session_id, $session_name, $preview_title, $preview_description, $preview_content, $video_url);

            // Execute the query
            if ($stmt->execute()) {
                $_SESSION['s_session_id'] = $s_session_id; // Store session ID for quiz form
                echo "<script>alert('Session created successfully!'); window.location.href='admin-quiz-add.php';</script>";
                exit();
            } else {
                $error = "Error inserting data: " . $stmt->error;
            }
            $stmt->close(); // Close statement
        } else {
            $error = "Error preparing query: " . $connection->error;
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
    <link rel="stylesheet" href="css/admin-form.css">
    <link rel="stylesheet" href="css/quiz-form.css?v=1.0">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Self Training Sessions</title>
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
    <h1>Add New <br> Self-Training Session</h1>
    <div class="container">

        <!-- Form for adding/editing sessions -->
        <form method="POST" action="admin-s-add.php">
            <div class="form-group">
                <label for="s_session_id">Session ID:</label>
                <input type="text" name="s_session_id" required>
            </div>
            <div class="form-group">
                <label for="session_name">Session Name:</label>
                <input type="text" name="session_name" required>
            </div>
            <div class="form-group">
                <label for="preview_title">Preview Title:</label>
                <input type="text" name="preview_title" required>
            </div>
            <div class="form-group">
                <label for="preview_description">Preview Description:</label>
                <textarea name="preview_description" required></textarea>
            </div>
            <div class="form-group">
                <label for="preview_content">Preview Content:</label>
                <textarea name="preview_content" required></textarea>
            </div>
            <div class="form-group">
                <label for="video_url">Video URL:</label>
                <input type="text" name="video_url" required>
            </div>
            <div class="submit-btn">
                <input type="submit" value="Submit Details">
                <input type="reset" value="Clear Details">
            </div>
        </form>
    </div>
</body>
</html>
