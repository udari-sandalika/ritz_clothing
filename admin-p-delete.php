<?php
session_start();
include 'db.php'; // Include your database connection

// Check if the session ID is passed in the URL
if (isset($_GET['p_session_id'])) {
    $p_session_id = mysqli_real_escape_string($connection, $_GET['p_session_id']);

    // Delete related records in the register table
    $deleteRegisterSQL = "DELETE FROM register WHERE p_session_id = '$p_session_id'";
    mysqli_query($connection, $deleteRegisterSQL);

    // Delete the session from the p_training table
    $deleteTrainingSQL = "DELETE FROM p_training WHERE p_session_id = '$p_session_id'";

    if (mysqli_query($connection, $deleteTrainingSQL)) {
        header("Location: admin-p-view.php?message=Session+deleted+successfully");
        exit();
    } else {
        echo "Error deleting session: " . mysqli_error($connection);
    }
}
 else {
    // Redirect if no session ID is passed
    header("Location: admin-p-view.php");
    exit();
}
?>