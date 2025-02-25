<?php
session_start();
include 'db.php';

// Get the JSON data from the POST request
$data = json_decode(file_get_contents('php://input'), true);

$p_session_id = $data['p_session_id'];
$session_date = $data['session_date']; // expected to be the full timestamp (YYYY-MM-DD)
$feedback_date = $data['feedback_date']; // Capture feedback date
$emp_id = $data['emp_id'];

// Step 1: Check if the user is registered for the session
$registrationQuery = "SELECT * FROM register WHERE emp_id = ? AND p_session_id = ?";
$registrationStmt = $connection->prepare($registrationQuery);
$registrationStmt->bind_param('ss', $emp_id, $p_session_id);
$registrationStmt->execute();
$registrationResult = $registrationStmt->get_result();

if ($registrationResult->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'You cannot give feedback because you are not registered for this session.']);
    exit();
}

// Step 2: Check if the user has already submitted feedback for this session and date
$feedbackQuery = "SELECT * FROM feedback WHERE emp_id = ? AND p_session_id = ? AND DATE(feedback_date) = DATE(?)";
$feedbackStmt = $connection->prepare($feedbackQuery);
$feedbackStmt->bind_param('sss', $emp_id, $p_session_id, $feedback_date);
$feedbackStmt->execute();
$feedbackResult = $feedbackStmt->get_result();

if ($feedbackResult->num_rows > 0) {
    echo json_encode(['success' => false, 'message' => 'You can only provide 1 feedback for a session per day.']);
    exit();
}

// If all checks pass, allow the user to proceed
echo json_encode(['success' => true]);
?>
