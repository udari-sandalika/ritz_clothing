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
    if ($filter_by == 's_session_id') {
        $sql = "SELECT s.s_session_id, s.session_name, s.is_disabled, q.quiz_id, q.quiz_title 
                FROM s_training s
                LEFT JOIN quizzes q ON s.s_session_id = q.s_session_id 
                WHERE s.s_session_id LIKE '%$search_value%'";
    } elseif ($filter_by == 'session_name') {
        $sql = "SELECT s.s_session_id, s.session_name, s.is_disabled, q.quiz_id, q.quiz_title 
                FROM s_training s
                LEFT JOIN quizzes q ON s.s_session_id = q.s_session_id 
                WHERE s.session_name LIKE '%$search_value%'";
    } else {
        $sql = "SELECT s.s_session_id, s.session_name, s.is_disabled, q.quiz_id, q.quiz_title 
                FROM s_training s
                LEFT JOIN quizzes q ON s.s_session_id = q.s_session_id";
    }
} else {
    // Default query to fetch all records
    $sql = "SELECT s.s_session_id, s.session_name, s.is_disabled, q.quiz_id, q.quiz_title 
            FROM s_training s
            LEFT JOIN quizzes q ON s.s_session_id = q.s_session_id";
}

$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" />
    <link rel="stylesheet" href="css/admin-table.css?v=1.1" />
    <link rel="stylesheet" href="css/login.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Self Training Sessions</title>
    <style>
        .success-message {
            color: green;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .disabled {
            color: red;
            font-weight: bold;
        }
    </style>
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
    <h1>Self Training Sessions</h1>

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
            <option value="s_session_id" <?= ($filter_by == 's_session_id') ? 'selected' : ''; ?>>Session ID</option>
            <option value="session_name" <?= ($filter_by == 'session_name') ? 'selected' : ''; ?>>Session Name</option>
        </select>
        <label for="filter_value">Value:</label>
        <input type="text" name="search_value" value="<?= htmlspecialchars($search_value); ?>" placeholder="Enter value...">
        <div class="filter-button">
            <button type="submit" name="search" class="search-btn">Search</button>
            <button type="button" name="clear" onclick="window.location.href='<?= $_SERVER['PHP_SELF']; ?>';" class="clear-btn">Clear</button>
        </div>
    </form>

    <!-- PHP to Display the Table -->
    <?php
    if ($result->num_rows > 0) {
        echo "<table class='training-table'>
                <thead>
                    <tr>
                        <th>Session ID</th>
                        <th>Title</th>
                        <th>Quiz ID</th>
                        <th>Quiz Title</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>";
    
            while ($row = $result->fetch_assoc()) {
                $s_session_id = htmlspecialchars($row['s_session_id']);
                $session_name = htmlspecialchars($row['session_name']);
                $quiz_id = htmlspecialchars($row['quiz_id'] ?? 'N/A');
                $quiz_title = htmlspecialchars($row['quiz_title'] ?? 'N/A');
                $is_disabled = $row['is_disabled'];
    
                echo "<tr>
                        <td>$s_session_id</td>
                        <td>$session_name</td>
                        <td>$quiz_id</td>
                        <td>$quiz_title</td>
                        <td>
                            <a href='admin-s-edit.php?id={$s_session_id}' class='action-btn edit-btn'>Edit</a>";
    
                // Show Enable/Disable action based on is_disabled status
                if ($is_disabled) {
                    echo "<a href='admin-s-disable.php?s_session_id={$s_session_id}&action=enable' class='action-btn enable-btn'>Enable</a>";
                } else {
                    echo "<a href='admin-s-disable.php?s_session_id={$s_session_id}&action=disable' class='action-btn disable-btn'>Disable</a>";
                }
    
                echo "      <a href='#' class='action-btn delete-btn' onclick=\"confirmDelete('$s_session_id', '$session_name')\">Delete</a>
                        </td>
                    </tr>";
            }
    
        echo "</tbody></table>";
    } else {
        echo "<p>No self training sessions found.</p>";
    }
    
    $connection->close();
    ?>
</div>

<script>
function confirmDelete(s_session_id, session_name) {
    if (confirm("Are you sure you want to delete the session: " + session_name + "?")) {
        // If the user confirms, redirect to the delete.php page with the session ID
        window.location.href = "admin-s-delete.php?s_session_id=" + s_session_id;
    }
}
</script>

</body>
</html>
