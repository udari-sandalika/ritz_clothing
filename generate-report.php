<?php 
require('fpdf/fpdf.php'); // Include FPDF library

// Include database connection
include 'db.php';

// Fetch parameters from the URL
$session_id = $_GET['p_session_id'];
$session_date = $_GET['session_date'];
$session_name = $_GET['session_title']; // This holds the session title
$total_responses = isset($_GET['total_responses']) ? $_GET['total_responses'] : 0; // Default to 0 if not set

// Function to calculate the contribution of a question
function calculateContribution($connection, $session_id, $question, $session_date) {
    $total = 0;
    for ($rating = 5; $rating >= 1; $rating--) {
        $total += calculateRatingPercentage($connection, $session_id, $question, $rating, $session_date);
    }
    return $total;
}

// Function to calculate satisfaction percentage
function calculateRatingPercentage($connection, $session_id, $question, $rating, $session_date) {
    $questionColumn = "question" . substr($question, -1);
    $totalQuery = "SELECT COUNT(*) as total_feedbacks FROM feedback 
                   WHERE p_session_id = '$session_id' AND DATE(created_at) = '$session_date'";
    $totalResult = mysqli_query($connection, $totalQuery);
    $totalRow = mysqli_fetch_assoc($totalResult);
    $totalFeedbacks = $totalRow['total_feedbacks'];

    $ratingQuery = "SELECT COUNT(*) as rating_count FROM feedback 
                    WHERE p_session_id = '$session_id' AND $questionColumn = '$rating' AND DATE(created_at) = '$session_date'";
    $ratingResult = mysqli_query($connection, $ratingQuery);
    $ratingRow = mysqli_fetch_assoc($ratingResult);
    $ratingCount = $ratingRow['rating_count'];

    return ($totalFeedbacks > 0) ? ($ratingCount / $totalFeedbacks) * $rating : 0;
}

// Calculate total satisfaction and contributions for each question
$totalSatisfaction = 0;
$totalQuestions = 9; // Total number of questions
$questionContributions = [];
$questionLabels = [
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

for ($i = 1; $i <= $totalQuestions; $i++) {
    $contribution = calculateContribution($connection, $session_id, "Q$i", $session_date);
    $questionContributions[$i] = $contribution;
    $totalSatisfaction += $contribution;
}

$satisfactionPercentage = ($totalSatisfaction / ($totalQuestions * 5)) * 100;
$dissatisfactionPercentage = 100 - $satisfactionPercentage; // Calculate dissatisfaction as 100 - satisfaction

// Identify areas for improvement
$improvementAreas = [];

foreach ($questionContributions as $question => $contribution) {
    if ($contribution < 4) {
        $improvementAreas[] = $questionLabels[$question];
    }
}

// Class definition for PDF
class PDF extends FPDF
{
    // Define the header for the PDF document
    function Header()
    {
        global $session_id, $session_name, $session_date, $total_responses, $satisfactionPercentage, $dissatisfactionPercentage;

        $this->SetFont('Arial', 'BU', 16);
        $this->Cell(0, 10, "Analysis Report of the Session", 0, 1, 'C');
        $this->Ln(2);
        $this->SetFont('Arial', '', 12);
        $this->Cell(0, 10, "Session ID: $session_id", 0, 1, 'L');
        $this->Cell(0, 10, "Session Name: $session_name", 0, 1, 'L');
        $this->Cell(0, 10, "Session Date: $session_date", 0, 1, 'L');
        $this->Cell(0, 10, "Total Responses: $total_responses", 0, 1, 'L');
        $this->Cell(0, 10, "Total Satisfaction: " . number_format($satisfactionPercentage, 2) . "%", 0, 1, 'L');
        $this->Cell(0, 10, "Total Dissatisfaction: " . number_format($dissatisfactionPercentage, 2) . "%", 0, 1, 'L');
        $this->Ln(10);
        
        // Draw border for the page
        $this->Rect(5, 5, 200, 287); // (x, y, width, height)
    }

    // Define the footer for the PDF document
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }

    // Display the question contributions
    function QuestionContributions($questionContributions, $improvementAreas, $questionLabels)
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Each Question Contribution Amount:', 0, 1, 'L');

        $this->SetFont('Arial', '', 12);
        foreach ($questionContributions as $question => $contribution) {
            $this->Cell(0, 10, 'Q' . str_pad($question, 2, '0', STR_PAD_LEFT) . ' - ' . $questionLabels[$question] . ': ' . number_format($contribution, 2), 0, 1, 'L');
        }

        $this->Ln(5);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Areas Needing Improvement (below 4):', 0, 1, 'L');
        
        // Check if there are improvement areas
        if (empty($improvementAreas)) {
            $this->SetFont('Arial', '', 12);
            $this->Cell(0, 10, 'The session was going well!', 0, 1, 'L');
        } else {
            // Show each area needing improvement as a bullet point
            $this->SetFont('Arial', '', 12);
            foreach ($improvementAreas as $area) {
                $this->Cell(5, 10, chr(149), 0, 0, 'L'); // Bullet point using ASCII code for bullet
                $this->Cell(0, 10, ' ' . $area, 0, 1, 'L');
            }
        }
    }
}

// Create a new PDF document
$pdf = new PDF();
$pdf->AddPage();
$pdf->QuestionContributions($questionContributions, $improvementAreas, $questionLabels);
$pdf->Output();
?>
