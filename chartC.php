<?php
// chartC.php: Donut Chart for Total Satisfaction
include 'db.php';

$p_session_id = $_GET['p_session_id'];
$session_date = $_GET['session_date'];

// Check if totalSatisfactionPercentage is set, else set a default value
$totalSatisfactionPercentage = $_GET['satisfaction_percentage'];

// Get total contributions and ratings for donut chart
$query = "SELECT COUNT(*) as total_count FROM feedback 
          WHERE p_session_id = '$p_session_id' 
          AND DATE(created_at) = '$session_date'";
$result = mysqli_query($connection, $query);
$row = mysqli_fetch_assoc($result);
$total_count = $row['total_count'];

$satisfied = 0; // Number of satisfied responses
$dissatisfied = 0; // Number of dissatisfied responses

// Count satisfied (ratings 4 and 5)
$query_satisfied = "SELECT COUNT(*) as satisfied_count FROM feedback 
                    WHERE p_session_id = '$p_session_id' 
                    AND DATE(created_at) = '$session_date'
                    AND (question1 IN (4, 5) OR question2 IN (4, 5) OR question3 IN (4, 5)
                    OR question4 IN (4, 5) OR question5 IN (4, 5) OR question6 IN (4, 5)
                    OR question7 IN (4, 5) OR question8 IN (4, 5) OR question9 IN (4, 5))";
$result = mysqli_query($connection, $query_satisfied);
$row = mysqli_fetch_assoc($result);
$satisfied = $row['satisfied_count'];

// Count dissatisfied (ratings 1, 2, and 3)
$query_dissatisfied = "SELECT COUNT(*) as dissatisfied_count FROM feedback 
                       WHERE p_session_id = '$p_session_id' 
                       AND DATE(created_at) = '$session_date'
                       AND (question1 IN (1, 2, 3) OR question2 IN (1, 2, 3) OR question3 IN (1, 2, 3)
                       OR question4 IN (1, 2, 3) OR question5 IN (1, 2, 3) OR question6 IN (1, 2, 3)
                       OR question7 IN (1, 2, 3) OR question8 IN (1, 2, 3) OR question9 IN (1, 2, 3))";
$result = mysqli_query($connection, $query_dissatisfied);
$row = mysqli_fetch_assoc($result);
$dissatisfied = $row['dissatisfied_count'];

// Calculate percentages
$satisfied_percentage = ($total_count > 0) ? ($satisfied / $total_count) * 100 : 0;
$dissatisfied_percentage = ($total_count > 0) ? ($dissatisfied / $total_count) * 100 : 0;
$totalDissatisfactionPercentage = 100 - $totalSatisfactionPercentage;

// Now you can use totalSatisfactionPercentage in your script or pass it to the chart if needed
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
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .chart-container {
            width: 80%; /* Adjust this for larger/smaller chart size */
            height: 400px; /* Fixed height for the chart */
            display: flex;
            justify-content: center;
            align-items: center;
        }

        canvas {
            max-width: 100%; /* Make the canvas responsive */
            height: auto; /* Maintain aspect ratio */
        }
    </style>
</head>
<body>
    <div class="chart-container">
        <canvas id="donutChart" width="900" height="500"></canvas>
    </div>

    <script>
    const satisfiedPercentage = <?php echo $satisfied_percentage; ?>;
    const dissatisfiedPercentage = <?php echo $dissatisfied_percentage; ?>;
    const totalSatisfactionPercentage = <?php echo $totalSatisfactionPercentage; ?>; // Use total satisfaction percentage if needed
    const totalDissatisfactionPercentage = <?php echo $totalDissatisfactionPercentage; ?>; // Use total satisfaction percentage if needed

    const donutData = {
        labels: ['Satisfied', 'Dissatisfied'],
        datasets: [{
            label: 'Satisfaction Distribution',
            data: [totalSatisfactionPercentage, totalDissatisfactionPercentage],
            backgroundColor: ['#CD8B30', '#242F71'],
            borderColor: '#CD8B30', // Border color for the segments
            borderWidth: 2 // Border width
        }]
    };

    const donutConfig = {
        type: 'doughnut',
        data: donutData,
        options: {
            responsive: true,
            maintainAspectRatio: false, // Allows flexibility for size adjustments
            plugins: {
                legend: {
                    position: 'top',
                    labels: {
                        color: '#fff', // Legend text color for satisfaction theme
                        padding: 20,
                        font: {
                            size: 16 // Increase legend font size
                        },
                    }
                },
                title: {
                    display: true,
                    text: 'Satisfaction Distribution',
                    color: '#fff', // Title text color
                    font: {
                        size: 24 // Increase title font size
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(tooltipItem) {
                            const label = tooltipItem.label;
                            const value = tooltipItem.raw.toFixed(1); // Percentage with 1 decimal point
                            return `${label}: ${value}%`;
                        }
                    }
                },
            }
        },
        plugins: [{
            id: 'textInSegments',
            afterDatasetDraw: function(chart) {
                const ctx = chart.ctx;
                const datasets = chart.data.datasets;
                const meta = chart.getDatasetMeta(0);

                datasets.forEach((dataset, datasetIndex) => {
                    const total = dataset.data.reduce((acc, value) => acc + value, 0);

                    // Loop through each segment and draw the text inside it
                    meta.data.forEach((dataPoint, index) => {
                        const value = dataset.data[index];
                        const percentage = ((value / total) * 100).toFixed(1);
                        const text = `${percentage}%`;

                        // Get the position of the center of the segment
                        const { x, y } = dataPoint.tooltipPosition();

                        // Set text color based on the segment color
                        ctx.fillStyle = ['#242F71', '#CD8B30'];
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                        ctx.font = 'bold 16px Arial';

                        // Draw the text inside the segment
                        ctx.fillText(text, x, y);
                    });
                });
            }
        }]
    };

    const donutChart = new Chart(
        document.getElementById('donutChart'),
        donutConfig
    );
    </script>

</body>
</html>
