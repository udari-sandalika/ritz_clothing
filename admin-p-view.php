<?php
// Include the database connection file
require_once 'db.php';

// Initialize variables for search functionality
$filter_by = '';
$search_value = '';

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET['search'])) {
    $filter_by = $_GET['filter_by'];
    $search_value = $_GET['search_value'];

    // Build SQL query based on filter
    if ($filter_by == 'p_session_id') {
        $sql = "SELECT p_session_id, title, is_disabled FROM p_training WHERE p_session_id LIKE '%$search_value%'";
    } elseif ($filter_by == 'title') {
        $sql = "SELECT p_session_id, title, is_disabled FROM p_training WHERE title LIKE '%$search_value%'";
    } else {
        $sql = "SELECT p_session_id, title, is_disabled FROM p_training";
    }
} else {
    // Default query to fetch all records
     // Fetch data from the database
$sql = "SELECT p_session_id, title, is_disabled, is_feedback_enable FROM p_training"; // Updated query
}

$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="css/admin-table.css?v=1.0" />
    <link rel="stylesheet" href="css/login.css">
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

<div class="container">
    <h1>Physical Training Sessions</h1>

    <!-- Display Success Message -->
    <?php
    if (isset($_GET['message'])) {
        echo "<script>alert('" . htmlspecialchars($_GET['message']) . "');</script>";
    }
    ?>

    <!-- Filter Form -->
    <form method="GET" class="filter-form">
        <label for="filter_by">Filter By:</label>
        <select name="filter_by">
            <option value="">Select</option>
            <option value="p_session_id" <?= ($filter_by == 'p_session_id') ? 'selected' : ''; ?>>Session ID</option>
            <option value="title" <?= ($filter_by == 'title') ? 'selected' : ''; ?>>Session Name</option>
        </select>
        <label for="filter_value">Value:</label>
        <input type="text" name="search_value" value="<?= htmlspecialchars($search_value); ?>" placeholder="Enter value...">
        <div class="filter-button">
            <button type="submit" name="search" class="search-btn">Search</button>
            <button type="button" name="clear" onclick="window.location.href='<?= $_SERVER['PHP_SELF']; ?>';" class="clear-btn">Clear</button>
        </div>
    </form>

<?php
if ($result->num_rows > 0) {
    echo "<table class='training-table'>
            <thead>
                <tr>
                    <th>Session ID</th>
                    <th>Title</th>
                    <th>Action</th>
                    <th>Feedback</th>
                </tr>
            </thead>
            <tbody>";

    while ($row = $result->fetch_assoc()) {
        $p_session_id = htmlspecialchars($row['p_session_id']);
        $session_name = htmlspecialchars($row['title']);
        $is_disabled = $row['is_disabled'];
        $feedback_enabled = $row['is_feedback_enable']; // Fetch the feedback enabled status

        echo "<tr>
                        <td>$p_session_id</td>
                        <td>$session_name</td>
                        <td>
                            <a href='admin-p-edit.php?id={$p_session_id}' class='action-btn edit-btn'>Edit</a>";
    
        // Show Enable/Disable action based on is_disabled status
        if ($is_disabled) {
            echo "<a href='admin-p-disable.php?p_session_id={$p_session_id}&action=enable' class='action-btn enable-btn'>Enable</a>";
        } else {
            echo "<a href='admin-p-disable.php?p_session_id={$p_session_id}&action=disable' class='action-btn disable-btn'>Disable</a>";
        }

        echo "      <a href='#' class='action-btn delete-btn' onclick=\"confirmDelete('$p_session_id', '$session_name')\">Delete</a>
                    <a href='#' class='action-btn cancel-btn' onclick=\"confirmCancel('$p_session_id', '$session_name')\">Cancel</a>
                </td>
                <td>";

        // Feedback enable/disable logic{
            if ($feedback_enabled) {
                echo "<a href='admin-p-disable.php?p_session_id={$p_session_id}&action=disable_feedback' class='action-btn feedback-btn'>Disable Feedback</a>";
            } else {
                echo "<a href='admin-p-disable.php?p_session_id={$p_session_id}&action=enable_feedback' class='action-btn feedback-btn'>Enable Feedback</a>";
            }

        echo "</td></tr>";
    }

    echo "</tbody></table>";
} else {
    echo "<p>No physical training sessions found.</p>";
}
    
    $connection->close();
    ?>
</div>

<script>
// JavaScript function for confirmation
function confirmCancel(p_session_id, session_name) {
    if (confirm('Are you sure you want to send cancel emails for "' + session_name + '"?')) {
        // Redirect to a PHP script to handle the email sending
        window.location.href = 'p-cancel-email.php?p_session_id=' + p_session_id + '&session_name=' + encodeURIComponent(session_name);
    }
}

function confirmDelete(p_session_id, session_name) {
    if (confirm("Are you sure you want to delete the session: " + session_name + "?")) {
        // If the user confirms, redirect to the delete.php page with the session ID
        window.location.href = "admin-p-delete.php?p_session_id=" + p_session_id;
    }
}
</script>

</body>
</html>
