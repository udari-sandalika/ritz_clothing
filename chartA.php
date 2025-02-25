<?php
// chartA.php
include 'db.php'; // Include your database connection file

$p_session_id = $_GET['p_session_id'];
$session_date = $_GET['session_date'];

// Query to get total responses based on session_id and session_date
$totalResponsesQuery = "SELECT COUNT(*) as total_responses FROM feedback 
                        WHERE p_session_id = '$p_session_id' 
                        AND DATE(created_at) = '$session_date'";
$totalResponsesResult = mysqli_query($connection, $totalResponsesQuery);
$totalResponsesRow = mysqli_fetch_assoc($totalResponsesResult);
$totalResponses = $totalResponsesRow['total_responses']; // Store total responses

// Array of descriptions for each question
$questionDescriptions = [
    1 => "Course content was sufficient to achieve the learning goals.",
    2 => "Trainer spoke clearly and could be easily heard.",
    3 => "Trainer fostered engagement and encouraged participation.",
    4 => "Participant gained new knowledge or insights from the training.",
    5 => "Course materials were easy to understand and helpful for learning.",
    6 => "Participant's intention to apply the training in their job.",
    7 => "Satisfaction with the physical or virtual training environment.",
    8 => "Programme met the participant’s expectations and quality standards.",
    9 => "Participant would recommend the training to others."
];

// Query to fetch question-wise rating percentages
$questionRatings = [];
for ($i = 1; $i <= 9; $i++) {
    for ($rating = 5; $rating >= 1; $rating--) {
        $query = "SELECT COUNT(*) as rating_count FROM feedback 
                  WHERE p_session_id = '$p_session_id' 
                  AND DATE(created_at) = '$session_date'
                  AND question$i = '$rating'";
        $result = mysqli_query($connection, $query);
        $row = mysqli_fetch_assoc($result);
        $questionRatings[$i][$rating] = $row['rating_count'];
    }
}

// Output the chart script
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Feedback Chart</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="css/admin-table.css" />
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body {
            display: flex; /* Use flexbox for centering */
            justify-content: center; /* Center horizontally */
            align-items: center; /* Center vertically */
            min-height: 100vh; /* Full height for vertical centering */
            margin: 0; /* Remove default margin */
        }
        #chartsContainer {
            position: relative; /* To position arrows */
            margin: 30px; /* Space between charts */
        }
        .chart {
            margin: 30px; /* Space between charts */
            border: 1px solid #CD8B30;
        }
        canvas {
            width: 500px !important; /* Make canvas take full width */
            height: 400px !important; /* Set height for canvas */
            color: #CD8B30; /* Arrow color */
            margin: 30px; /* Space between charts */
        }
        .arrow {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            font-size: 24px; /* Size of the arrows */
            color: #CD8B30; /* Arrow color */
            cursor: pointer; /* Change cursor to pointer */
            z-index: 1000; /* Ensure arrows are above charts */
        }
        .left-arrow {
            left: -40px; /* Position left arrow */
        }
        .right-arrow {
            right: -40px; /* Position right arrow */
        }
        .description {
            text-align: center;
            margin-top: 10px;
            font-size: 16px;
            color: #CD8B30;
        }
            .total-responses {
            position: absolute;
            top: 10px;
            left: 10px;
            font-size: 18px;
            color: #CD8B30;
        }
    </style>
</head>
<body>

<div class="total-responses">
    Total Responses: <?php echo $totalResponses; ?> <!-- Display the total responses -->
</div>
<body>
<div id="chartsContainer">
    <i class="fas fa-chevron-left arrow left-arrow" onclick="changeChart(-1)"></i> <!-- Left Arrow Icon -->
    <i class="fas fa-chevron-right arrow right-arrow" onclick="changeChart(1)"></i> <!-- Right Arrow Icon -->

    <?php for ($i = 1; $i <= 9; $i++): ?>
        <div class="chart" id="chart-<?php echo $i; ?>" style="display: none;">
            <canvas id="barChart<?php echo $i; ?>" style="width: 100%; height: 400px;"></canvas>
            <p class="description"><?php echo $questionDescriptions[$i]; ?></p> <!-- Add description here -->
<script>
const data<?php echo $i; ?> = {
    labels: ['Strongly Agree', 'Agree', 'Neutral', 'Disagree', 'Strongly Disagree'], // Updated X-axis labels (ratings)
    datasets: [{
        label: 'Responses',
        data: [
            <?php echo implode(',', [
                $questionRatings[$i][5],
                $questionRatings[$i][4],
                $questionRatings[$i][3],
                $questionRatings[$i][2],
                $questionRatings[$i][1]
            ]); ?>
        ],
        backgroundColor: '#CD8B30', // Bar color
    }]
};

const barChart<?php echo $i; ?> = new Chart(
    document.getElementById('barChart<?php echo $i; ?>'),
    {
        type: 'bar',
        data: data<?php echo $i; ?>,
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Question <?php echo $i; ?>',
                    font: {
                        size: 20,
                        weight: 'bold'
                    },
                    color: '#CD8B30' // Set title color here
                },
                legend: {
                    labels: {
                        font: {
                            size: 20,
                            weight: 'bold'
                        },
                        color: '#CD8B30' // Set legend text color (e.g. "Responses")
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    title: {
                        display: true,
                        text: 'Number of Responses',
                        color: '#fff',
                        size: 20,
                    },
                    ticks: {
                        stepSize: 1,
                        color: '#CD8B30' // Y-axis ticks color
                    }
                },
                x: {
                    title: {
                        display: true,
                        text: 'Ratings',
                        color: '#fff', // X-axis title color
                        size: 20
                    },
                    ticks: {
                        color: '#CD8B30' // X-axis labels (rating words) color
                    },
                    grid: {
                        display: true, // Show grid lines on x-axis
                        color: '#000000', // Color of grid lines (black)
                        lineWidth: 2 // Thickness of the grid lines (bold)
                    }
                }
            }
        }
    }
);
</script>
        </div>
    <?php endfor; ?>
</div>

<script>
    let currentChartIndex = 0;
    const charts = document.querySelectorAll('.chart');
    charts[currentChartIndex].style.display = 'block'; // Show the first chart

    function changeChart(direction) {
        charts[currentChartIndex].style.display = 'none'; // Hide current chart
        currentChartIndex += direction; // Move to next/previous chart

        // Wrap around if out of bounds
        if (currentChartIndex < 0) {
            currentChartIndex = charts.length - 1;
        } else if (currentChartIndex >= charts.length) {
            currentChartIndex = 0;
        }

        charts[currentChartIndex].style.display = 'block'; // Show new chart
    }
</script>
</body>
</html>
