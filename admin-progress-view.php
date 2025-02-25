<?php 
session_start();
include 'db.php'; // Include your database connection file

// Function to check if a summary exists
function summaryExists($connection, $sessionID, $quizID) {
    $query = "
        SELECT COUNT(*) as count 
        FROM quiz_summary 
        WHERE s_session_id = '$sessionID' AND quiz_id = '$quizID'
    ";
    $result = $connection->query($query);
    if ($result) {
        $row = $result->fetch_assoc();
        return $row['count'] > 0; // Return true if count is more than 0
    }
    return false; // Return false if there was an error in the query
}

// Query to fetch raw data for analysis from quiz_results, quizzes, and s_training tables
$query = "
    SELECT 
        qr.s_session_id,
        qr.quiz_id,
        q.quiz_title,
        qr.emp_id,
        qr.score,
        qr.attempt,
        qr.percentage,
        s.session_name
    FROM quiz_results qr
    JOIN quizzes q ON qr.quiz_id = q.quiz_id
    JOIN s_training s ON q.s_session_id = s.s_session_id
";

$result = $connection->query($query);

// Initialize an array to hold calculated values
$summaryData = [];

// Process the fetched data
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $sessionID = $row['s_session_id'];
        $quizID = $row['quiz_id'];
        $quizTitle = $row['quiz_title'];
        $sessionName = $row['session_name'];

        // Initialize if not set
        if (!isset($summaryData[$sessionID][$quizID])) {
            $summaryData[$sessionID][$quizID] = [
                'session_name' => $sessionName,
                'quiz_title' => $quizTitle,
                'total_users' => [],
                'total_attempts' => 0,
                'total_score' => 0,
                'pass_count' => 0,
                'fail_count' => 0,
            ];
        }

        // Track distinct users for total users count
        if (!in_array($row['emp_id'], $summaryData[$sessionID][$quizID]['total_users'])) {
            $summaryData[$sessionID][$quizID]['total_users'][] = $row['emp_id'];
        }

        // Sum up the attempts and scores
        $summaryData[$sessionID][$quizID]['total_attempts'] += $row['attempt'];
        $summaryData[$sessionID][$quizID]['total_score'] += $row['percentage'];

        // Count passes and fails
        if ($row['percentage'] >= 50) {
            $summaryData[$sessionID][$quizID]['pass_count']++;
        } else {
            $summaryData[$sessionID][$quizID]['fail_count']++;
        }
    }
}

// Prepare to insert or update summary data into quiz_summary table
foreach ($summaryData as $sessionID => $quizzes) {
    foreach ($quizzes as $quizID => $data) {
        $totalUsers = count($data['total_users']);
        $totalAttempts = $data['total_attempts'];
        $totalScore = $data['total_score'];
        $averageScore = $totalAttempts > 0 ? ROUND($totalScore / $totalAttempts, 2) : 0;
        $passCount = $data['pass_count'];
        $failCount = $data['fail_count'];
        
        // Calculate pass and fail rates
        $passRate = $totalAttempts > 0 ? ROUND($passCount / $totalUsers * 100, 2) : 0;
        $failRate = $totalAttempts > 0 ? ROUND($failCount / $totalUsers * 100, 2) : 0;

        // Insert or update summary data into the quiz_summary table
        $insertQuery = "
            INSERT INTO quiz_summary (s_session_id, session_name, quiz_id, quiz_title, total_users, total_attempts, total_score, average_score, pass_rate, fail_rate)
            VALUES ('$sessionID', '{$data['session_name']}', '$quizID', '{$data['quiz_title']}', $totalUsers, $totalAttempts, $totalScore, $averageScore, $passRate, $failRate)
            ON DUPLICATE KEY UPDATE 
                total_users = VALUES(total_users),
                total_attempts = VALUES(total_attempts),
                total_score = VALUES(total_score),
                average_score = VALUES(average_score),
                pass_rate = VALUES(pass_rate),
                fail_rate = VALUES(fail_rate)
        ";

        if ($connection->query($insertQuery) !== TRUE) {
            echo "Error updating summary for Quiz ID: $quizID and Session ID: $sessionID - " . $connection->error;
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/admin-table.css?v=1.0" />
    <link rel="stylesheet" href="css/login.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Quiz Summary</title>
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
<section class="quiz-analysis">
    <h1>Session Quiz Summary</h1>
    <table class="analysis-table">
        <thead>
            <tr>
                <th>Session ID</th>
                <th>Session Name</th>
                <th>Quiz ID</th>
                <th>Quiz Title</th>
                <th>Total Users</th>
                <th>Total Score</th>
                <th>Total Attempts</th>
                <th>Average Score</th>
                <th>Pass Rate (%)</th>
                <th>Fail Rate (%)</th>
            </tr>
        </thead>
        <tbody>
        <?php
            // Query to fetch data from quiz_summary table
            $summaryQuery = "SELECT * FROM quiz_summary";
            $summaryResult = $connection->query($summaryQuery);

            // Check if there are any results
            if ($summaryResult->num_rows > 0) {
                while ($row = $summaryResult->fetch_assoc()) {
                    echo "<tr>
                        <td>{$row['s_session_id']}</td>
                        <td>{$row['session_name']}</td>
                        <td>{$row['quiz_id']}</td>
                        <td>{$row['quiz_title']}</td>
                        <td>{$row['total_users']}</td>
                        <td>{$row['total_score']}</td>
                        <td>{$row['total_attempts']}</td>
                        <td>{$row['average_score']}</td>
                        <td>{$row['pass_rate']}</td>
                        <td>{$row['fail_rate']}</td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='10'>No data available</td></tr>";
            }
            ?>
        </tbody>
    </table>
</section>
</div>

</body>
</html>
