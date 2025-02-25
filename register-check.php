<?php
session_start();
include 'db.php';
include 'p-register-email.php'; // Include the email script

// Check if the request is an AJAX request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Get data from the AJAX request
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate input
    if (isset($data['p_session_id'], $data['session_name'], $data['emp_id'], $data['email'], $data['contact_no'])) {
        $p_session_id = mysqli_real_escape_string($connection, $data['p_session_id']);
        $session_name = mysqli_real_escape_string($connection, $data['session_name']);
        $emp_id = mysqli_real_escape_string($connection, $data['emp_id']);
        $email = mysqli_real_escape_string($connection, $data['email']);
        $contact_no = mysqli_real_escape_string($connection, $data['contact_no']);

        // Check if the user is already registered for the same session
        $check_query = "SELECT * FROM register WHERE emp_id = '$emp_id' AND p_session_id = '$p_session_id'";
        $check_result = mysqli_query($connection, $check_query);

        if (mysqli_num_rows($check_result) > 0) {
            echo json_encode(['success' => false, 'error' => 'You are already registered for this session.']);
            exit();
        }

        // Get the session details (date, time, venue) from the `p_training` table
        $session_query = "SELECT date, time, venue FROM p_training WHERE p_session_id = '$p_session_id'";
        $session_result = mysqli_query($connection, $session_query);
        $session_details = mysqli_fetch_assoc($session_result);

        // Fetch current date and time
        $current_date_time = new DateTime();
        $session_date_time = new DateTime($session_details['date'] . ' ' . $session_details['time']);

        // Check if the session date/time has passed or if it's within 1 hour of the start time
        $one_hour_before = clone $session_date_time;
        $one_hour_before->modify('-1 hour');

        if ($current_date_time > $session_date_time) {
            echo json_encode(['success' => false, 'error' => 'You cannot register for this session because the date and time have passed.']);
            exit();
        } elseif ($current_date_time >= $one_hour_before) {
            echo json_encode(['success' => false, 'error' => 'You cannot register for this session because registration must be done at least 1 hour before the session starts.']);
            exit();
        }

        // Insert data into the register table
        $insert_query = "INSERT INTO register (p_session_id, session_name, emp_id, email, contact_no) 
                         VALUES ('$p_session_id', '$session_name', '$emp_id', '$email', '$contact_no')";

        if (mysqli_query($connection, $insert_query)) {
            // Send the registration email after successful insertion
            $session_date = $session_details['date'];
            $venue = $session_details['venue'];

            $email_sent = sendRegistrationEmail($email, $emp_id, $p_session_id, $session_name, $session_date, $venue);
            
            if ($email_sent) {
                echo json_encode(['success' => true, 'message' => 'Registration successful. We sent you a confirmation email.']);
            } else {
                echo json_encode(['success' => true, 'message' => 'Registration successful, but email could not be sent.']);
            }
        } else {
            echo json_encode(['success' => false, 'error' => 'Registration failed due to a database error: ' . mysqli_error($connection)]);
        }
    } else {
        echo json_encode(['success' => false, 'error' => 'Invalid input']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>
