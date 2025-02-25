<?php  
session_start();
include 'db.php';

// Ensure the user is logged in
if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}
// Retrieve the user's answers from the session
$userAnswers = isset($_SESSION['user_answers']) ? $_SESSION['user_answers'] : [];
$emp_id = $_SESSION['login_user'];
$s_session_id = $_GET['s_session_id'];

// Check if quiz_id is set in GET (since it's in the URL)
if (!isset($_GET['quiz_id'])) {
    die("Quiz ID is not provided.");
}

$quiz_id = $_GET['quiz_id'];  // Now get the quiz_id from the URL (GET)

// Fetch display name of the logged-in user
$sql = "SELECT display_name FROM employee_details WHERE emp_id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("s", $emp_id);
$stmt->execute();
$result = $stmt->get_result();
$display_name = ($result && $result->num_rows > 0) ? $result->fetch_assoc()['display_name'] : "User";

// Retrieve the quiz result and attempt number from the database
$resultQuery = "SELECT score, percentage, attempt FROM quiz_results WHERE emp_id = ? AND quiz_id = ? AND s_session_id = ?";
$stmt = $connection->prepare($resultQuery);
$stmt->bind_param("sis", $emp_id, $quiz_id, $s_session_id);
$stmt->execute();
$quizResult = $stmt->get_result()->fetch_assoc();

$resultMessage = "";
$attempt_number = $quizResult ? $quizResult['attempt'] : 0;

if ($quizResult) {
    $score = $quizResult['score'];
    $percentage = $quizResult['percentage'];

    // Fetch total number of questions
    $totalQuestionsQuery = "SELECT COUNT(*) AS total FROM quiz_questions WHERE quiz_id = ?";
    $stmt = $connection->prepare($totalQuestionsQuery);
    $stmt->bind_param("i", $quiz_id);
    $stmt->execute();
    $totalQuestionsResult = $stmt->get_result()->fetch_assoc();
    $totalQuestions = $totalQuestionsResult['total'];

    $resultMessage = "<p>Your percentage: $percentage%</p> You scored $score out of $totalQuestions.";
} else {
    $resultMessage = "<p>No results found for this quiz.</p>";
}

// Retrieve the quiz title for display
$quizQuery = "SELECT quiz_title FROM quizzes WHERE quiz_id = ?";
$stmt = $connection->prepare($quizQuery);
$stmt->bind_param("i", $quiz_id);
$stmt->execute();
$result = $stmt->get_result();
$quiz_title = $result->fetch_assoc()['quiz_title'];

// Retrieve the questions for the result page
$questionQuery = "SELECT * FROM quiz_questions WHERE quiz_id = ?";
$stmt = $connection->prepare($questionQuery);
$stmt->bind_param("i", $quiz_id);
$stmt->execute();
$questionsResult = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz - <?php echo htmlspecialchars($quiz_title); ?></title>
    <link rel="stylesheet" href="css/quiz-form.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css"/>
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <title>Quiz Results - Ritz Training & Development</title>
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
        <ul class="links">
            <li><a href="events.php">Home</a></li>
            <li><a href="contactus.php">Contact Us</a></li>
            <li class="profile">
                <a href="#"><i class="fas fa-user"></i><span class="display_name"><?php echo htmlspecialchars($display_name); ?></span></a>
                <ul class="dropdown">
                    <li><a href="profile.php">Profile</a></li>
                    <li class="user-logout"><a href="logout.php">Logout</a></li>
                </ul>
            </li>
        </ul>
    </div>
</header>

<div class="form-container">
    <h2>Quiz Results</h2>
    <h3 style="text-align:center;"><?php echo htmlspecialchars($quiz_title); ?></h3>
    <div style="text-align: right;">Attempt No: <?php echo $attempt_number; ?></div>
    <?php echo $resultMessage; ?>

    <ol>
    <?php while ($question = $questionsResult->fetch_assoc()):
    $question_id = $question['question_id'];
    $correct_answer = (string)$question['correct_answer']; // Convert to string if necessary
    $user_answer = isset($userAnswers[$question_id]) ? (string)$userAnswers[$question_id] : null; // Get the user's answer from the session

    // Determine if the answer is correct or not
    $is_correct = ($user_answer === $correct_answer); // Use strict comparison
?>
<li class="question">
    <label>
        <?php if ($is_correct): ?>
            <span class="question-correct">
                ✔ <?php echo htmlspecialchars($question['question_text']); ?>
            </span>
        <?php else: ?>
            <span class="question-incorrect">
                ✘ <?php echo htmlspecialchars($question['question_text']); ?>
            </span>
        <?php endif; ?>
    </label><br>

    <?php 
    // Loop through each answer option (assuming there are 4 options)
    for ($i = 1; $i <= 4; $i++): 
        $option_text = htmlspecialchars($question["answer_option_$i"]);
        $is_user_answer = ($i == $user_answer); // Check if this option is the user's answer
        $is_correct_option = ($i == $correct_answer);  // Check if this option is the correct answer
        
        // Number the options
        $option_number = $i; // This will give us 1, 2, 3, 4

        // Apply different styles based on whether it's correct or incorrect
        if ($is_user_answer && !$is_correct): 
            // Show the user's wrong answer in red
            echo "<span class='wrong-answer'>$option_number. $option_text</span><br>";
        elseif ($is_correct_option && $is_correct):
            // Show the correct answer in green (only for correct answers)
            echo "<span class='correct-answer'>$option_number. $option_text</span><br>";
        else:
            // Just display the other options without highlighting
            echo "$option_number. $option_text<br>";
        endif;
    endfor;

    // If the user was wrong, display the correct answer below the options
    if (!$is_correct): ?>
        <div class="correct-response">
            Correct answer: 
            <span class="correct-answer"><?php echo htmlspecialchars($question['answer_option_' . $correct_answer]); ?></span>
        </div>
    <?php endif; ?>
</li>
<?php endwhile; ?>


</ol>


    <div class="back-home">
        <p><a href="events.php">Go back to Home</a></p>
    </div>
</div>
<footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
