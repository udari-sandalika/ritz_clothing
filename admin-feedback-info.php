<?php 
session_start();
include 'db.php'; // Include your database connection file

// Fetch p_session_id and session_date from the URL
$p_session_id = isset($_GET['p_session_id']) ? $_GET['p_session_id'] : null;
$session_date = isset($_GET['session_date']) ? $_GET['session_date'] : null;

// Ensure both parameters are provided
if ($p_session_id === null || $session_date === null) {
    die("Session ID and Session Date are required.");
}

// Query to get the total responses for the given session and date
$totalResponsesQuery = "SELECT COUNT(*) as total_responses FROM feedback
                        WHERE p_session_id = '$p_session_id'
                        AND DATE(created_at) = '$session_date'";
$totalResponsesResult = mysqli_query($connection, $totalResponsesQuery);
$totalResponsesRow = mysqli_fetch_assoc($totalResponsesResult);
$totalResponses = $totalResponsesRow['total_responses']; // Store total responses

// Fetch feedback data for the specified session ID and date
$query = "SELECT f.p_session_id, p.title, DATE(f.created_at) as session_date
          FROM feedback f
          JOIN p_training p ON f.p_session_id = p.p_session_id 
          WHERE f.p_session_id = '$p_session_id' AND DATE(f.created_at) = '$session_date'
          GROUP BY f.p_session_id, session_date"; // Group by session and date
$result = mysqli_query($connection, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($connection));
}

// Store results in an array
$sessions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $sessions[] = $row; // Store each row in the sessions array
}

// Fetch the title from the sessions array
$p_session_title = isset($sessions[0]['title']) ? $sessions[0]['title'] : '';

// Function to calculate contribution for each rating
function calculateRatingPercentage($connection, $p_session_id, $question, $rating, $session_date) {
    $questionColumn = "question" . substr($question, -1); // e.g., question1, question2, ...

    // Total feedbacks for this session and date
    $totalQuery = "SELECT COUNT(*) as total_feedbacks FROM feedback 
                   WHERE p_session_id = '$p_session_id' AND DATE(created_at) = '$session_date'";
    $totalResult = mysqli_query($connection, $totalQuery);
    
    if (!$totalResult) {
        die("Total query failed: " . mysqli_error($connection));
    }
    
    $totalRow = mysqli_fetch_assoc($totalResult);
    $totalFeedbacks = $totalRow['total_feedbacks'];

    // Count how many feedbacks have the specific rating for the question
    $ratingQuery = "SELECT COUNT(*) as rating_count FROM feedback 
                    WHERE p_session_id = '$p_session_id' AND $questionColumn = '$rating' AND DATE(created_at) = '$session_date'";
    
    $ratingResult = mysqli_query($connection, $ratingQuery);
    
    if (!$ratingResult) {
        die("Rating query failed: " . mysqli_error($connection));
    }
    
    $ratingRow = mysqli_fetch_assoc($ratingResult);
    $ratingCount = $ratingRow['rating_count'];

    if ($totalFeedbacks > 0) {
        return ($ratingCount / $totalFeedbacks) * $rating; // Direct contribution
    } else {
        return 0;
    }
}

function calculateTotalContribution($connection, $p_session_id, $question, $session_date) {
    $totalContribution = 0;
    for ($rating = 5; $rating >= 1; $rating--) {
        $contribution = calculateRatingPercentage($connection, $p_session_id, $question, $rating, $session_date);
        $totalContribution += $contribution;
    }
    return $totalContribution;
}

// Loop through each session and calculate satisfaction
foreach ($sessions as $row) {
    $p_session_id = $row['p_session_id'];
    $p_session_title = $row['title'];
    $session_date = $row['session_date']; // Extract session date

    $totalSatisfaction = 0;
    $totalQuestions = 9; // Total number of questions

    for ($i = 1; $i <= $totalQuestions; $i++) {
        $totalContribution = calculateTotalContribution($connection, $p_session_id, "Q$i", $session_date);
        $totalSatisfaction += $totalContribution;
    }

    // Calculate total satisfaction percentage
    $satisfactionPercentage = ($totalSatisfaction / ($totalQuestions * 5)) * 100;

    // Insert or update data in the summary table
    $insertQuery = "INSERT INTO session_satisfaction_summary (p_session_id, title, session_date, total_satisfaction)
                    VALUES ('$p_session_id', '$p_session_title', '$session_date', '$satisfactionPercentage')
                    ON DUPLICATE KEY UPDATE total_satisfaction = '$satisfactionPercentage'";

    if (!mysqli_query($connection, $insertQuery)) {
        die("Insert query failed: " . mysqli_error($connection));
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/admin-table.css" />
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Physical Training Sessions</title>
    <style>
        td {
            text-align: right !important; /* Enforce right alignment */
        }
        .tile-container {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 20px;
            margin-top: 150px;
            margin-right: 50px
        }

        .tile {
            width: 300px;
            height: 150px;
            background-color: #f1f1f1;
            display: flex;
            justify-content: center;
            align-items: center;
            border: 1px solid #ccc;
            cursor: pointer;
            background-color: #CD8B30;
            transition: background-color 0.3s ease;
        }

        .tile:hover {
            background-color: #FFFFFF1A;
        }

        .tile-container i {
            margin-right:10px;
        }
        .total-responses {
            position: absolute;
            top: 120px;
            left:15px;
            font-size: 18px;
            color: #CD8B30;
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

<div class="total-responses">
    Total Responses: <?php echo $totalResponses; ?> <!-- Display the total responses -->
</div>

<div class="tile-container">
    <!-- Tile for Chart A -->
    <div class="tile" onclick="openInfoCenter('chartA.php', '<?php echo $row['p_session_id']; ?>', '<?php echo $row['session_date']; ?>')">
        <i class="fas fa-chart-line"></i> Individual Question Ratings
    </div>

    <!-- Tile for Chart B -->
    <div class="tile" onclick="openInfoCenter('chartB.php', '<?php echo $row['p_session_id']; ?>', '<?php echo $row['session_date']; ?>')">
        <i class="fas fa-chart-bar"></i> Overall Question Satisfaction
    </div>

    <!-- Tile for Chart C -->
    <div class="tile" onclick="openInfoCenter('chartC.php', '<?php echo $row['p_session_id']; ?>', '<?php echo $row['session_date']; ?>', '<?php echo number_format(($totalSatisfaction / ($totalQuestions * 5)) * 100, 2, '.', ''); ?>')">
        <i class="fas fa-chart-pie"></i> Total Satisfaction Percentage
    </div>
</div>

<script>
    function openInfoCenter(chartPage, sessionId, sessionDate, satisfactionPercentage) {
        // Specify the dimensions for the popup window
        const width = 800; // Width of the popup
        const height = 600; // Height of the popup
        const left = (window.screen.width / 2) - (width / 2); // Center the popup horizontally
        const top = (window.screen.height / 2) - (height / 2); // Center the popup vertically

        // Open the specified chart page in a popup window
        window.open(
            chartPage + "?p_session_id=" + sessionId + "&session_date=" + encodeURIComponent(sessionDate) + "&satisfaction_percentage=" + encodeURIComponent(satisfactionPercentage),
            "ChartPopup", // Name of the window
            `width=${width},height=${height},top=${top},left=${left},resizable=yes`
        );
    }
</script>

<div class="container">
    <div class="table-container">
    <?php
    // Loop through the stored session results and display a table
    if (empty($sessions)) {
        echo "<p>No feedback found for the selected session and date.</p>";
    } else {
        foreach ($sessions as $row) {
            $p_session_id = $row['p_session_id'];
            $p_session_title = $row['title'];
            $session_date = $row['session_date']; // Extract session date
            ?>

            <table>
            <caption><h2><?php echo "Session ID: $p_session_id <br> Title: $p_session_title <br> Date: $session_date"; ?></h2></caption>
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Strongly Agree (5)</th>
                        <th>Agree (4)</th>
                        <th>Neutral (3)</th>
                        <th>Disagree (2)</th>
                        <th>Strongly Disagree (1)</th>
                        <th>Total</th>
                        <th>Percentage</th>
                    </tr>
                </thead>
                <tbody>
                <tbody>
    <?php
        $totalSatisfaction = 0; // Initialize total satisfaction variable
        $totalQuestions = 9; // Total number of questions
        for ($i = 1; $i <= $totalQuestions; $i++):
            $totalContribution = calculateTotalContribution($connection, $p_session_id, "Q$i", $session_date);
            $totalSatisfaction += $totalContribution; // Accumulate total satisfaction
            // Calculate the percentage for each question based on its contribution
            $questionPercentage = ($totalContribution / ($totalQuestions * 5)) * 100;
    ?>
        <tr>
            <th>Q<?php echo $i; ?></th>
            <td ><?php echo number_format(calculateRatingPercentage($connection, $p_session_id, "Q$i", 5, $session_date), 2, '.', ''); ?></td>
            <td><?php echo number_format(calculateRatingPercentage($connection, $p_session_id, "Q$i", 4, $session_date), 2, '.', ''); ?></td>
            <td><?php echo number_format(calculateRatingPercentage($connection, $p_session_id, "Q$i", 3, $session_date), 2, '.', ''); ?></td>
            <td><?php echo number_format(calculateRatingPercentage($connection, $p_session_id, "Q$i", 2, $session_date), 2, '.', ''); ?></td>
            <td><?php echo number_format(calculateRatingPercentage($connection, $p_session_id, "Q$i", 1, $session_date), 2, '.', ''); ?></td>
            <td><?php echo number_format($totalContribution, 2, '.', ''); ?></td>
            <!-- Display the percentage contribution of this question -->
            <td><?php echo number_format($questionPercentage, 2, '.', ''); ?>%</td>
        </tr>
    <?php endfor; ?>
    <tr>
        <th colspan="5">Total Satisfaction Percentage</th>
        <td colspan="3" style="text-align: right; font-size: 16px;"><?php echo number_format(($totalSatisfaction / ($totalQuestions * 5)) * 100, 2, '.', ''); ?>%</td>
    </tr>
    </tbody>
    </table>
<?php
        }
    }
    ?>
</div>
    <div class="back-home" style="display: flex; justify-content: space-between; align-items: center;">
        <p style="margin: 0;"><a href="admin-feedback-view.php" style="text-align: left;">Go Back to Feedback View</a></p>
        <button class="btn" style="text-align: right;" onclick="redirectToReport()">Report Generation</button>
    </div>
</div>
<script>
    function redirectToReport() {
        var sessionId = "<?php echo $p_session_id; ?>";
        var sessionDate = "<?php echo $session_date; ?>";
        var sessionTitle = "<?php echo $p_session_title; ?>"; // This should hold the session title
        var sessionResponses = "<?php echo $totalResponses; ?>"; // This should hold total responses

        // Redirect to generate-report.php with session parameters
        window.location.href = `generate-report.php?p_session_id=${sessionId}&session_date=${sessionDate}&session_title=${sessionTitle}&total_responses=${sessionResponses}`;
    }
</script>

</body>
</html>
