<?php
require_once 'db.php'; // Include the database connection

if (isset($_GET['p_session_id']) && isset($_GET['action'])) {
    $p_session_id = $_GET['p_session_id'];
    $action = $_GET['action'];
    $sql = "";
    $message = "";

    // Determine action and prepare SQL statement
    if ($action == 'disable') {
        $sql = "UPDATE p_training SET is_disabled = 1 WHERE p_session_id = ?";
        $message = "Session disabled successfully.";
    } elseif ($action == 'enable') {
        $sql = "UPDATE p_training SET is_disabled = 0 WHERE p_session_id = ?";
        $message = "Session enabled successfully.";
    } elseif ($action == 'enable_feedback') {
        // Enable feedback logic
        $sql = "UPDATE p_training SET is_feedback_enable = 1 WHERE p_session_id = ?";
        $message = "Feedback has been enabled successfully.";
    } elseif ($action == 'disable_feedback') {
        // Disable feedback logic
        $sql = "UPDATE p_training SET is_feedback_enable = 0 WHERE p_session_id = ?";
        $message = "Feedback has been disabled successfully.";
    } else {
        // Handle unexpected actions
        $message = "Invalid action specified.";
        header("Location: admin-p-view.php?message=" . urlencode($message));
        exit();
    }

    // Execute SQL statement
    if ($stmt = $connection->prepare($sql)) {
        $stmt->bind_param('s', $p_session_id);
        if ($stmt->execute()) {
            // Only set the message if the execution was successful
            header("Location: admin-p-view.php?message=" . urlencode($message));
        } else {
            // Handle execution error
            $message = "Error executing query: " . $stmt->error;
            header("Location: admin-p-view.php?message=" . urlencode($message));
        }
        $stmt->close();
    } else {
        // Handle preparation error
        $message = "Error preparing query: " . $connection->error;
        header("Location: admin-p-view.php?message=" . urlencode($message));
    }

} else {
    // If the parameters are not set, redirect with an error message
    $message = "Invalid request.";
    header("Location: admin-p-view.php?message=" . urlencode($message));
}

$connection->close();
?>
