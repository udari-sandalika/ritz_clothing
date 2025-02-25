<?php
require_once 'db.php'; // Include the database connection

if (isset($_GET['s_session_id']) && isset($_GET['action'])) {
    $p_session_id = $_GET['s_session_id'];
    $action = $_GET['action'];

    // Toggle is_disabled status
    if ($action == 'disable') {
        $sql = "UPDATE s_training SET is_disabled = 1 WHERE s_session_id = ?";
        $message = "Session disabled successfully.";
    } else if ($action == 'enable') {
        $sql = "UPDATE s_training SET is_disabled = 0 WHERE s_session_id = ?";
        $message = "Session enabled successfully.";
    }

    if ($stmt = $connection->prepare($sql)) {
        $stmt->bind_param('s', $p_session_id);
        $stmt->execute();
        $stmt->close();
    }

    // Redirect back to the admin view page with a success message
    header("Location: admin-s-view.php?message=" . urlencode($message));
    exit();
}

$connection->close();
?>