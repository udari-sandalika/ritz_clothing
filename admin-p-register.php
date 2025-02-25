<?php
session_start();
include 'db.php';

// Initialize filter variables
$filter_by = '';
$filter_value = '';
$query_details = "SELECT r.*, e.initials, e.email AS emp_email, e.contactNo 
                  FROM register r
                  JOIN employee_details e ON r.emp_id = e.emp_id";

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve filter values from the form
    $filter_by = $_POST['filter_by'] ?? '';
    $filter_value = $_POST['filter_value'] ?? '';

    // Build the query with filters
    if (!empty($filter_by) && !empty($filter_value)) {
        $query_details .= " WHERE r.$filter_by LIKE '%" . mysqli_real_escape_string($connection, $filter_value) . "%'";
    }
}

// Finalize the query
$query_details .= " ORDER BY r.p_session_id, r.emp_id";
$result_details = mysqli_query($connection, $query_details);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/admin-table.css" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login.css?v=1.0" />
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
    <h1>Physical Training Session Registered Details</h1>

    <form method="POST" action="" class="filter-form">
        <label for="filter_by">Filter By:</label>
        <select id="filter_by" name="filter_by">
            <option value="">Select</option>
            <option value="p_session_id" <?php if ($filter_by == 'p_session_id') echo 'selected'; ?>>Session ID</option>
            <option value="session_name" <?php if ($filter_by == 'session_name') echo 'selected'; ?>>Session Name</option>
            <option value="emp_id" <?php if ($filter_by == 'emp_id') echo 'selected'; ?>>Employee ID</option>
            <option value="initials" <?php if ($filter_by == 'initials') echo 'selected'; ?>>Employee Name</option>
        </select>

        <label for="filter_value">Value:</label>
        <input type="text" id="filter_value" name="filter_value" value="<?php echo htmlspecialchars($filter_value); ?>">

        <div class="filter-button">
            <button type="submit" class="search-btn">Search</button>
            <button type="button" class="clear-btn" onclick="clearFilters()">Clear</button>
        </div>
    </form>

    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Session ID</th>
                <th>Session Name</th>
                <th>Employee ID</th>
                <th>Employee Name</th>
                <th>Email</th>
                <th>Contact Number</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $counter = 1;
            if ($result_details && mysqli_num_rows($result_details) > 0) {
                while ($row = mysqli_fetch_assoc($result_details)) {
                    echo '<tr>';
                    echo '<td>' . $counter . '</td>'; 
                    echo '<td>' . htmlspecialchars($row['p_session_id']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['session_name']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['emp_id']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['initials']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['emp_email']) . '</td>';
                    echo '<td>' . htmlspecialchars($row['contactNo']) . '</td>';
                    echo '</tr>';
                    $counter++; 
                }
            } else {
                echo '<tr><td colspan="7">No registrations found.</td></tr>';
            }
            ?>
        </tbody>
    </table>
</div>

<script>
function clearFilters() {
    document.getElementById('filter_by').selectedIndex = 0; // Reset filter select
    document.getElementById('filter_value').value = ''; // Clear filter input
    document.querySelector('.filter-form').submit(); // Submit the form to refresh data
}
</script>

</body>
</html>
