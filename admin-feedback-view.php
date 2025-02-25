<?php
session_start();
include 'db.php'; // Include your database connection file

// Fetch data from the session_satisfaction_summary table
$sql = "SELECT p_session_id, session_date, title, total_satisfaction FROM session_satisfaction_summary";
$result = $connection->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/admin-table.css?v=1.0" />
    <link rel="stylesheet" href="css/login.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Physical Training Sessions</title>
    <style>
        .info-button {
            background-color: #34c759; /* Light green for edit */
            margin-bottom: 5px;
        }
        .info-button:hover {
            background-color: #28a745; /* Darker green on hover */
            color: var(--dark-blue);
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
    <h1>Session Feedback Summary</h1>
    <table>
        <thead>
            <tr>
                <th>No.</th>
                <th>Session Date</th>
                <th>Session ID</th>
                <th>Session Name</th>
                <th>Total Satisfaction</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php if ($result->num_rows > 0): ?>
                <?php $count = 1; ?>
                <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo $count++; ?></td>
                        <td><?php echo $row['session_date']; ?></td>
                        <td><?php echo $row['p_session_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['title']); ?></td>
                        <td><?php echo $row['total_satisfaction']; ?>%</td>
                        <td>
                            <button class="action-btn edit-btn" onclick="openInfoCenter('<?php echo $row['p_session_id']; ?>', '<?php echo $row['session_date']; ?>')">InfoCenter</button>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6">No records found</td>
                </tr>
            <?php endif; ?>
            <div>
    <button class="action-btn edit-btn" onclick="updateSatisfaction()">Update Table</button>
</div>

<script>
function updateSatisfaction() { 
    // Disable the button to prevent multiple clicks
    var button = document.querySelector("button");
    button.disabled = true;
    
    // Create a new XMLHttpRequest object
    var xhr = new XMLHttpRequest();
    // Configure it: POST-request to the update-satisfaction.php
    xhr.open("POST", "update-satisfaction.php", true);
    
    // Set up a function to handle the response
    xhr.onload = function () {
        // Re-enable the button after the request completes
        button.disabled = false;

        // Log the server's response for debugging
        console.log(xhr.responseText); 

        // Check if the request was successful
        if (xhr.status === 200) {
            // Display the success message from the server
            alert("Session satisfaction data successfully updated." + xhr.responseText); // Show the message returned by PHP
            location.reload(); // Reload the page to see updated records
        } else {
            alert("Error updating satisfaction table: " + xhr.statusText);
            console.error("Error status: " + xhr.status); // Log error status for debugging
        }
    };

    // Send the request
    xhr.send();
}

    function openInfoCenter(sessionId, sessionDate) {
        // Redirect to admin-feedback-view.php with p_session_id and session_date as query parameters
        window.location.href = "admin-feedback-info.php?p_session_id=" + sessionId + "&session_date=" + encodeURIComponent(sessionDate);
    }
</script>


</body>
</html>

