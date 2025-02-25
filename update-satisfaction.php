<?php
session_start();
include 'db.php'; // Include your database connection file

// Fetch all sessions with feedback that are not already in session_satisfaction_summary
$query = "SELECT f.p_session_id, p.title, DATE(f.created_at) AS session_date, MAX(f.created_at) AS last_feedback_time
          FROM feedback f 
          JOIN p_training p ON f.p_session_id = p.p_session_id
          LEFT JOIN session_satisfaction_summary sss
          ON f.p_session_id = sss.p_session_id AND DATE(f.created_at) = sss.session_date
          WHERE sss.updated_at IS NULL OR f.created_at > sss.updated_at
          GROUP BY f.p_session_id, session_date";

$result = mysqli_query($connection, $query);

if (!$result) {
    die("Query failed: " . mysqli_error($connection));
}

// Store results in an array
$sessions = [];
while ($row = mysqli_fetch_assoc($result)) {
    $sessions[] = $row; // Store each row in the sessions array
}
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

    if (mysqli_query($connection, $insertQuery)) {
        $_SESSION['success_message'] = "Session satisfaction data successfully updated.";
        header("Location: admin-feedback-views.php");
        exit();
    } else {
        die("Insert query failed: " . mysqli_error($connection));
    }
}

?>
