<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the session ID is passed in the URL
if (isset($_GET['s_session_id'])) {
    $p_session_id = mysqli_real_escape_string($connection, $_GET['s_session_id']);

    // Delete the session from the p_training table
    $deleteTrainingSQL = "DELETE FROM s_training WHERE s_session_id = '$s_session_id'";

    if (mysqli_query($connection, $deleteTrainingSQL)) {
        header("Location: admin-s-view.php?message=Session+deleted+successfully");
        exit();
    } else {
        echo "Error deleting session: " . mysqli_error($connection);
    }
}
 else {
    // Redirect if no session ID is passed
    header("Location: admin-s-view.php");
    exit();
}
?>