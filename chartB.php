<?php
// chartB.php: Radar Chart for Overall Satisfaction
include 'db.php';

$p_session_id = $_GET['p_session_id'];
$session_date = $_GET['session_date'];

// Calculate satisfaction score for each question
$satisfactionScores = [];
$lowSatisfactionQuestions = [];
$highSatisfactionQuestions = [];
$totalScore = 0;

for ($i = 1; $i <= 9; $i++) {
    $totalContribution = 0;
    $totalResponses = 0; // Variable to count total responses for each question

    for ($rating = 5; $rating >= 1; $rating--) {
        $query = "SELECT COUNT(*) as rating_count FROM feedback 
                  WHERE p_session_id = '$p_session_id' 
                  AND DATE(created_at) = '$session_date'
                  AND question$i = '$rating'";
        $result = mysqli_query($connection, $query);
        $row = mysqli_fetch_assoc($result);
        
        $totalContribution += $row['rating_count'] * $rating;
        $totalResponses += $row['rating_count']; // Count total responses for calculating average
    }

    // Calculate average score only if there are responses
    $averageScore = $totalResponses > 0 ? $totalContribution / $totalResponses : 0;
    $satisfactionScores[$i] = $averageScore;
    $totalScore += $averageScore;

    // Analysis: Identify low and high satisfaction questions
    if ($averageScore < 3) {
        $lowSatisfactionQuestions[] = "Q$i";
    }
    if ($averageScore > 4) {
        $highSatisfactionQuestions[] = "Q$i";
    }
}

$averageSatisfaction = $totalScore / 9;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Chart and Analysis</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="css/admin-table.css" />
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center; /* Center horizontally */
        }

        .chart-container {
            width: 80%; /* Adjust width as needed */
            display: flex;
            justify-content: center; /* Center the chart horizontally */
            margin-top:-70px;
        }

        .analysis {
            text-align: center; /* Center the text in the analysis */
            margin-top: -20px;
        }
    </style>
</head>
<body>
    <div class="chart-container">
        <canvas id="radarChart"></canvas>
    </div>
    
    <!-- Satisfaction Analysis Summary -->
    <div class="analysis">
        <h2>Feedback Analysis</h2>
        <p><strong>Average Satisfaction Score:</strong> <?php echo round($averageSatisfaction, 2); ?></p>

        <?php if (!empty($lowSatisfactionQuestions)): ?>
            <p><strong>Areas for Improvement:</strong> 
                These questions received lower satisfaction (below 3): <?php echo implode(', ', $lowSatisfactionQuestions); ?>
            </p>
        <?php endif; ?>

        <?php if (!empty($highSatisfactionQuestions)): ?>
            <p><strong>Strengths:</strong> 
                These questions received high satisfaction (above 4): <?php echo implode(', ', $highSatisfactionQuestions); ?>
            </p>
        <?php endif; ?>

        <?php if (empty($lowSatisfactionQuestions)): ?>
            <p><strong>Overall:</strong> High satisfaction across all questions!</p>
        <?php endif; ?>
    </div>

    <script>
        const radarData = {
    labels: [
        'Q1 - Course content', 
        'Q2 - Trainer clarity', 
        'Q3 - Engagement', 
        'Q4 - New knowledge', 
        'Q5 - Course materials', 
        'Q6 - Job application', 
        'Q7 - Environment', 
        'Q8 - Expectations met', 
        'Q9 - Recommendation'
    ],
    datasets: [{
        label: 'Satisfaction', // This is the dataset label
        data: [<?php echo implode(',', $satisfactionScores); ?>],
        backgroundColor: 'rgba(205, 139, 48, 0.2)', // Light background
        borderColor: '#CD8B30', // Dark border
        pointBackgroundColor: '#CD8B30', // Point color
        fill: true // Fill under the line
    }]
};

const radarConfig = {
    type: 'radar',
    data: radarData,
    options: {
        scales: {
            r: {
                beginAtZero: true,
                max: 5, // Maximum rating
                grid: {
                    color: 'rgba(255, 255, 255, 1)', // Set grid lines that divide questions to white
                    circular: true, // Ensure the grid is circular
                },
                angleLines: {
                    color: 'rgba(255, 255, 255, 1)', // Set the dividing lines for questions (radial lines) to white
                },
                ticks: {
                    color: '#ffff', // Change ticks (radial axis) color
                    backdropColor: 'rgba(255, 255, 255, 0.2)', // Optional: add backdrop color for better readability
                    font: {
                        size: 14,  // Increase tick font size for better visibility
                    }
                },
                pointLabels: {
                    color: '#CD8B30', // Change label color (labels around the radar chart)
                    font: {
                        weight: 'bold' // Make labels bold
                    }
                }
            }
        },
        plugins: {
            legend: {
                display: true, // Ensure the legend is displayed
                position: 'top', // Position of the legend
                labels: {
                    color: '#CD8B30', // Set legend label color to #CD8B30
                    padding: 110,  // Adjust to reduce the space between the legend label and the chart
                    font: {
                        size: 14, // Optionally adjust the font size of the legend
                    }
                }
            }
        }
    }
};

const radarChart = new Chart(
    document.getElementById('radarChart'),
    radarConfig
);



    </script>
</body>
</html>
