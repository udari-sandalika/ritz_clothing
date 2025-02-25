<?php 
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}

$emp_id = $_SESSION['login_user'];

// Fetch the user's display name and email
$sql = "SELECT emp_id, display_name, email, contactNo FROM employee_details WHERE emp_id = '$emp_id'";
$result = mysqli_query($connection, $sql);
$display_name = ($result && mysqli_num_rows($result) > 0) ? mysqli_fetch_assoc($result) : null;

// Fetch the training sessions from the database
$trainings_query = "SELECT * FROM p_training";
$trainings_result = mysqli_query($connection, $trainings_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="js/popup.js" defer></script>
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="css/training.css?v=1.0"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Physical Training Sessions</title>
</head>
<body>
<header>
    <div class="navbar">
        <div class="nav-links">
            <div class="logo">
                <img src="../ritz_clothing/Images/logo.png" alt="Logo">
            </div>
            <div class="heading">RITZ CLOTHING</div>
        </div>
        <!-- Hamburger Icon -->
        <div class="mobileMenu" display="none">
            <div class="hamburger" onclick="toggleMenu()">☰</div>
            <ul class="mobileMenu-links" id="mobileMenu">
                <li class="close-btn" onclick="closeMenu()">✖</li> <!-- Close button -->
                <li><a href="events.php">Home</a></li>
                <li><a href="contactus.php">Contact Us</a></li>
                <li class="profile">
                    <a href="#"><i class="fas fa-user"></i><span class="display_name"><?php echo htmlspecialchars($display_name['display_name']); ?></span></a>
                    <ul class="dropdown">
                        <li><a href="profile.php">Profile</a></li>
                        <li class="user-logout"><a href="logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
        
        <!-- Links for desktop -->
        <div class="links">
            <ul class="links">
                <li><a href="events.php">Home</a></li>
                <li><a href="contactus.php">Contact Us</a></li>
                <li class="profile">
                    <a href="#"><i class="fas fa-user"></i><span class="display_name"><?php echo htmlspecialchars($display_name['display_name']); ?></span></a>
                    <ul class="dropdown">
                        <li><a href="profile.php">Profile</a></li>
                        <li class="user-logout"><a href="logout.php">Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</header>

<script>
function toggleMenu() {
    const mobileMenu = document.getElementById('mobileMenu');
    // Toggle the display of the mobile menu
    mobileMenu.style.display = (mobileMenu.style.display === 'flex') ? 'none' : 'flex';
}

function closeMenu() {
    const mobileMenu = document.getElementById('mobileMenu');
    mobileMenu.style.display = 'none'; // Hide the mobile menu
}
</script>

   <div class="training-container">
      <div class="training-box" id="p-training-box">
         <div class="training-content">
            <h2>Physical Training Sessions</h2>
         </div>
      </div>
   </div>

   <div class="products-container">
      <?php
      if ($trainings_result && mysqli_num_rows($trainings_result) > 0) {
          while ($training = mysqli_fetch_assoc($trainings_result)) {
              echo '<div class="product" data-name="p-' . $training['p_session_id'] . '">';
              echo '<h3>' . htmlspecialchars($training['title']) . '</h3>';
              echo '</div>';
          }
      } else {
          echo '<p>No training sessions available at the moment.</p>';
      }
      ?>
   </div>

   <div class="products-preview" id="hidden-video-section" style="display: none;">
    <?php
    if ($trainings_result && mysqli_num_rows($trainings_result) > 0) {
        mysqli_data_seek($trainings_result, 0); // Reset the pointer for the second loop
        while ($training = mysqli_fetch_assoc($trainings_result)) {
            echo '<div class="preview" data-target="p-' . $training['p_session_id'] . '">';
            echo '<i class="fas fa-times"></i>';
            echo '<h3>' . htmlspecialchars($training['title']) . '</h3>';
            echo '<h2>' . htmlspecialchars($training['description']) . '</h2>';
            echo '<ul type="circle">';
            echo '<li>' . htmlspecialchars($training['activities']) . '</li>';
            echo '</ul>';
            echo '<table class="price">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Venue</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>' . htmlspecialchars($training['date']) . '</td>
                            <td>' . htmlspecialchars($training['time']) . '</td>
                            <td>' . htmlspecialchars($training['venue']) . '</td>
                        </tr>
                    </tbody>
                  </table>';
            echo '<div class="buttons">';
            echo '<a href="#" class="register" data-session-id="' . $training['p_session_id'] . '" data-session-title="' . htmlspecialchars($training['title']) . '" data-session-date="' . htmlspecialchars($training['date']) . '" data-session-time="' . htmlspecialchars($training['time']) . '">Register</a>';
            // Disable feedback button if is_feedback_enable is 0
            $feedback_disabled = $training['is_feedback_enable'] == 0 ? 'disabled' : '';
            echo '<a href="#" class="feedback" data-session-id="' . htmlspecialchars($training['p_session_id']) . '" data-session-date="' . htmlspecialchars($training['date']) . '" ' . $feedback_disabled . '>Feedback</a>';
            echo '</div>';
            echo '</div>';
        }
    }
    ?>
    </div>

   <script>
   document.addEventListener('DOMContentLoaded', function() {
    const currentDateTime = new Date(); // Current date and time
    const registerButtons = document.querySelectorAll('.register');

    registerButtons.forEach(button => {
        const sessionId = button.getAttribute('data-session-id');
        const sessionTitle = button.getAttribute('data-session-title');
        const sessionDate = button.getAttribute('data-session-date'); // Format: YYYY-MM-DD
        const sessionTime = button.getAttribute('data-session-time'); // Format: HH:MM:SS

        // Combine date and time into a single Date object
        const sessionDateTime = new Date(`${sessionDate}T${sessionTime}`);

        // Calculate the time one hour before the session starts
        const oneHourBefore = new Date(sessionDateTime.getTime() - (60 * 60 * 1000));

        // Disable the button if the session date/time has passed or is within one hour of the start time
        if (currentDateTime > sessionDateTime) {
            button.disabled = true; // Session has already passed
            button.textContent = 'Session Passed'; // Optional: change button text
        } else if (currentDateTime >= oneHourBefore) {
            button.disabled = true; // Less than one hour to start
            button.textContent = 'Registration Closed'; // Optional: change button text
        }

        // Add click event listener for registration
        button.addEventListener('click', function(event) {
            // Only allow registration if the button is not disabled
            if (!button.disabled) {
                event.preventDefault();
                const empId = '<?php echo $display_name['emp_id']; ?>'; // Fetch employee ID
                const email = '<?php echo $display_name['email']; ?>'; // Fetch email
                const contactNo = '<?php echo $display_name['contactNo']; ?>'; // Fetch contact number

                fetch('register-check.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        p_session_id: sessionId,
                        session_name: sessionTitle,
                        emp_id: empId,
                        email: email,
                        contact_no: contactNo
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Registered successfully!');
                    } else {
                        alert(data.error); // Display the error message from the server
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                });
            } else {
                // Optional: Provide feedback if the button is disabled
                alert('This session is no longer available for registration.');
            }
        });
    });
});


document.addEventListener('DOMContentLoaded', function() {
    const feedbackButtons = document.querySelectorAll('.feedback');
    feedbackButtons.forEach(button => {
        // Check if the button is disabled
        if (button.hasAttribute('disabled')) {
            button.style.opacity = '0.5'; // Make it look disabled
            button.style.pointerEvents = 'none'; // Prevent click events
        }
        
        button.addEventListener('click', function(event) {
            // Check again if the button is disabled before proceeding
            if (button.hasAttribute('disabled')) {
                event.preventDefault(); // Prevent the default action
                alert('Feedback is not available for this session.'); // Optional alert
                return; // Exit the function early
            }

            const sessionId = this.getAttribute('data-session-id');
            const sessionDate = this.getAttribute('data-session-date');
            const empId = '<?php echo $display_name['emp_id']; ?>'; // Fetch employee ID

            // Get the current date (or a specific date if needed)
            const feedbackDate = new Date().toISOString(); // Current date and time in ISO format

            fetch('feedback-check.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    p_session_id: sessionId,
                    session_date: sessionDate,
                    feedback_date: feedbackDate, // Include the feedback date
                    emp_id: empId
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.href = 'feedback.php?p_session_id=' + encodeURIComponent(sessionId);
                } else {
                    alert(data.message);
                }
            })
            .catch(error => {
                console.error('Error:', error);
            });
        });
    });
});


   </script>
   <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>

</body>
</html>
