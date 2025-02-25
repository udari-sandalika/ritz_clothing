<?php
require_once 'db.php';

$emp_id = $_GET['id'] ?? '';

if ($emp_id) {
    // Delete the record from the database
    $stmt = $connection->prepare("DELETE FROM employee_details WHERE emp_id = ?");
    $stmt->bind_param("s", $emp_id);

    if ($stmt->execute()) {
        header("Location: admin-user-view.php");
        exit();
    } else {
        die("Error: " . $stmt->error);
    }

    $stmt->close();
}

$connection->close();
?>
