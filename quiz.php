<?php 
session_start();
include 'db.php';

// Ensure the user is logged in
if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}

$emp_id = $_SESSION['login_user'];
$sql = "SELECT display_name FROM employee_details WHERE emp_id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("s", $emp_id);
$stmt->execute();
$result = $stmt->get_result();
$display_name = ($result && $result->num_rows > 0) ? $result->fetch_assoc()['display_name'] : "User";

// Assuming $_POST['answer'] contains the user's answers
if (isset($_POST['answer'])) {
    // Store user answers in the session
    $_SESSION['user_answers'] = $_POST['answer'];
}

// Function to check if user's answer is correct
function checkAnswer($question_id, $user_answer) {
    global $connection;
    $query = "SELECT correct_answer FROM quiz_questions WHERE question_id = ?";
    $stmt = $connection->prepare($query);
    $stmt->bind_param("i", $question_id);
    $stmt->execute();
    $result = $stmt->get_result();
    return $result->num_rows > 0 && $user_answer == $result->fetch_assoc()['correct_answer'];
}

// Check if s_session_id is provided
if (isset($_GET['s_session_id'])) {
    $s_session_id = $_GET['s_session_id'];
    
    // Fetch quiz details
    $quizQuery = "SELECT * FROM quizzes WHERE s_session_id = ?";
    $stmt = $connection->prepare($quizQuery);
    $stmt->bind_param("s", $s_session_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $quiz = $result->fetch_assoc();
        $quiz_id = $quiz['quiz_id'];
        $quiz_title = $quiz['quiz_title'];
        $quiz_duration = $quiz['duration'] * 60; // Duration in seconds

        // Fetch quiz questions
        $questionQuery = "SELECT * FROM quiz_questions WHERE quiz_id = ?";
        $stmt = $connection->prepare($questionQuery);
        $stmt->bind_param("i", $quiz_id);
        $stmt->execute();
        $questionsResult = $stmt->get_result();

        // Retrieve current attempt number
        $checkQuery = "SELECT attempt FROM quiz_results WHERE emp_id = ? AND quiz_id = ? AND s_session_id = ?";
        $stmt = $connection->prepare($checkQuery);
        $stmt->bind_param("sis", $emp_id, $quiz_id, $s_session_id);
        $stmt->execute();
        $result = $stmt->get_result();
        $attempt = $result->num_rows > 0 ? $result->fetch_assoc()['attempt'] + 1 : 1; // Increment attempt
    } else {
        echo "No quiz found for this session.";
        exit;
    }
} else {
    echo "Invalid session ID.";
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $score = 0;
    $total_questions = 0;

    // Check if answers are submitted
    if (!empty($_POST['answer'])) {
        foreach ($_POST['answer'] as $question_id => $answer) {
            if (checkAnswer($question_id, $answer)) {
                $score++;
            }
            $total_questions++;
        }

        $percentage = ($total_questions > 0) ? ($score / $total_questions) * 100 : 0;

        // Check if a record already exists for the user
        $checkQuery = "SELECT * FROM quiz_results WHERE emp_id = ? AND quiz_id = ? AND s_session_id = ?";
        $stmt = $connection->prepare($checkQuery);
        $stmt->bind_param("sis", $emp_id, $quiz_id, $s_session_id);
        $stmt->execute();
        $result = $stmt->get_result();

        // Update or insert the quiz result
        if ($result->num_rows > 0) {
            // Update existing record
            $updateQuery = "UPDATE quiz_results SET score = ?, percentage = ?, attempt = ? WHERE emp_id = ? AND quiz_id = ? AND s_session_id = ?";
            $stmt = $connection->prepare($updateQuery);
            if (!$stmt) {
                echo "Error preparing update statement: " . $connection->error;
                exit();
            }
            $stmt->bind_param("idisis", $score, $percentage, $attempt, $emp_id, $quiz_id, $s_session_id);
            if ($stmt->execute()) {
                echo "Record updated successfully.";
            } else {
                echo "Error updating record: " . $stmt->error;
            }
        } else {
            // Insert new record
            $insertQuery = "INSERT INTO quiz_results (s_session_id, quiz_id, emp_id, score, percentage, attempt) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt = $connection->prepare($insertQuery);
            if (!$stmt) {
                echo "Error preparing insert statement: " . $connection->error;
                exit();
            }
            $stmt->bind_param("sisidi", $s_session_id, $quiz_id, $emp_id, $score, $percentage, $attempt);
            if ($stmt->execute()) {
                echo "Record inserted successfully.";
            } else {
                echo "Error inserting record: " . $stmt->error;
            }
        }

        // Redirect to submit page after storing result
        header("Location: quiz-result.php?s_session_id=" . urlencode($s_session_id) . "&quiz_id=" . urlencode($quiz_id));
        exit();
    } else {
        echo "No answers submitted.";
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz - <?php echo htmlspecialchars($quiz_title); ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="css/quiz-form.css?v=1.1" />
    <title>Quiz - Ritz Training & Development</title>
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
                    <a href="#"><i class="fas fa-user"></i><span class="display_name"><?php echo htmlspecialchars($display_name);?></span></a>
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
                    <a href="#"><i class="fas fa-user"></i><span class="display_name"><?php echo htmlspecialchars($display_name);?></span></a>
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

<div class="form-container">
    <h2><?php echo htmlspecialchars($quiz_title); ?></h2>
    <p id="timer">Time left: <?php echo gmdate("i:s", $quiz_duration); ?></p>
    <p style="text-align: right;">Attempt No: <?php echo htmlspecialchars($attempt); ?></p>

    <script>
        function startTimer(duration) {
            let timeLeft = duration;
            const timerElement = document.getElementById('timer');

            function updateTimer() {
                let minutes = Math.floor(timeLeft / 60);
                let seconds = timeLeft % 60;
                seconds = seconds < 10 ? '0' + seconds : seconds;
                timerElement.textContent = `Time left: ${minutes}:${seconds}`;

                if (timeLeft <= 0) {
                    clearInterval(timerInterval);
                    timerElement.textContent = "Time's up!";
                    document.getElementById('quizForm').submit(); // Automatically submit quiz
                } else {
                    timeLeft--;
                }
            }

            const timerInterval = setInterval(updateTimer, 1000);
            updateTimer(); // Call it once immediately
        }

        // Start the timer with the quiz duration
        startTimer(<?php echo $quiz_duration; ?>);
    </script>

    <?php if ($questionsResult->num_rows > 0): ?>
        <form id="quizForm" action="" method="post">
            <input type="hidden" name="quiz_id" value="<?php echo htmlspecialchars($quiz_id); ?>">
            <input type="hidden" name="s_session_id" value="<?php echo htmlspecialchars($s_session_id); ?>">

            <ol>
                <?php while ($question = $questionsResult->fetch_assoc()): 
                    $question_id = $question['question_id'];
                ?>
                    <li>
                        <label><?php echo htmlspecialchars($question['question_text']); ?></label><br>
                        <input type="radio" name="answer[<?php echo $question_id; ?>]" value="1"> <?php echo htmlspecialchars($question['answer_option_1']); ?><br>
                        <input type="radio" name="answer[<?php echo $question_id; ?>]" value="2"> <?php echo htmlspecialchars($question['answer_option_2']); ?><br>
                        <input type="radio" name="answer[<?php echo $question_id; ?>]" value="3"> <?php echo htmlspecialchars($question['answer_option_3']); ?><br>
                        <input type="radio" name="answer[<?php echo $question_id; ?>]" value="4"> <?php echo htmlspecialchars($question['answer_option_4']); ?><br>
                    </li>
                <?php endwhile; ?>
            </ol>
            <div class="submit-btn">
                <input type="submit" value="Submit Quiz">
                <input type="reset" value="Clear Quiz">
            </div>
        </form>
    <?php else: ?>
        <p>No quiz questions found.</p>
    <?php endif; ?>
</div>
<footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
