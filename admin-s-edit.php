<?php
session_start();
include 'db.php'; // Include your database connection file

// Get the session ID from the query parameter
$s_session_id = isset($_GET['id']) ? $_GET['id'] : '';

// Fetch the session details from the database if it's not a form submission
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $sql = "SELECT * FROM s_training WHERE s_session_id = '$s_session_id'";
    $result = mysqli_query($connection, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $session_name = $row['session_name'];
        $preview_title = $row['preview_title'];
        $preview_description = $row['preview_description'];
        $preview_content = $row['preview_content'];
        $video_url = $row['video_url'];
    } else {
        echo "No record found!";
        exit();
    }
}

// Check if the form has been submitted to update the session
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $session_name = mysqli_real_escape_string($connection, $_POST['session_name']);
    $preview_title = mysqli_real_escape_string($connection, $_POST['preview_title']);
    $preview_description = mysqli_real_escape_string($connection, $_POST['preview_description']);
    $preview_content = mysqli_real_escape_string($connection, $_POST['preview_content']);
    $video_url = mysqli_real_escape_string($connection, $_POST['video_url']);
    
    // Update the session in the database
    $sql = "UPDATE s_training 
            SET session_name='$session_name', preview_title='$preview_title', preview_description='$preview_description', preview_content='$preview_content', video_url='$video_url'
            WHERE s_session_id = '$s_session_id'";

    if (mysqli_query($connection, $sql)) {
        // Check for existing quiz
        $quiz_check_sql = "SELECT * FROM quizzes WHERE s_session_id = '$s_session_id'"; // Replace quiz_table with your actual quiz table name
        $quiz_check_result = mysqli_query($connection, $quiz_check_sql);

        // Redirect based on quiz existence
        if (mysqli_num_rows($quiz_check_result) > 0) {
            echo "<script>
                alert('Session details updated successfully. Redirecting to edit existing quiz.');
                window.location.href = 'admin-quiz-edit.php?s_session_id=$s_session_id';
            </script>";
        } else {
            echo "<script>
                alert('Session details updated successfully. No existing quiz found, redirecting to create a new quiz.');
                window.location.href = 'admin-quiz-edit.php?s_session_id=$s_session_id';
            </script>";
        }
    } else {
        $error = 'Error: ' . $sql . '<br>' . mysqli_error($connection);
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
    <link rel="stylesheet" href="css/admin-form.css" />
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
    <h1>Edit Self-Training Session</h1>
    <div class="container">
        <?php if (!empty($error)): ?>
            <p style="color: red;"><?php echo htmlspecialchars($error); ?></p>
        <?php endif; ?>

        <form action="admin-s-edit.php?id=<?php echo $s_session_id; ?>" method="POST">
            <!-- Hidden field to retain the session ID -->
            <input type="hidden" name="s_session_id" value="<?php echo $s_session_id; ?>">

            <div class="form-group">
                <label for="s_session_id">Session ID:</label>
                <input type="text" value="<?php echo $s_session_id; ?>" disabled>
            </div>
            <div class="form-group">
                <label for="session_name">Session Name:</label>
                <input type="text" name="session_name" value="<?php echo htmlspecialchars($session_name); ?>" required>
            </div>
            <div class="form-group">
                <label for="preview_title">Preview Title:</label>
                <input type="text" name="preview_title" value="<?php echo htmlspecialchars($preview_title); ?>" required>
            </div>
            <div class="form-group">
                <label for="preview_description">Preview Description:</label>
                <textarea name="preview_description" required><?php echo htmlspecialchars($preview_description); ?></textarea>
            </div>
            <div class="form-group">
                <label for="preview_content">Preview Content:</label>
                <textarea name="preview_content" required><?php echo htmlspecialchars($preview_content); ?></textarea>
            </div>
            <div class="form-group">
                <label for="video_url">Video URL:</label> 
                <input type="text" name="video_url" value="<?php echo htmlspecialchars($video_url); ?>" required>
            </div>
            <div class="submit-btn">
                <input type="submit" value="Save Changes">
                <input type="reset" value="Clear Changes">
            </div>
            <div class="quiz-link" style="text-align: center; margin-top:20px">
                <a href="admin-quiz-edit.php?s_session_id=<?php echo urlencode($s_session_id); ?>">Do you need to edit quiz session?</a>
                <a href="admin-s-view.php" style="margin-left:10px">Cancel</a>
            </div>
        </form>

    </div>
</body>
</html>
