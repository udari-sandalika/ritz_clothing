<?php
session_start();
include 'db.php'; // Include database connection

// Get the session ID from the URL
$s_session_id = isset($_GET['s_session_id']) ? $_GET['s_session_id'] : '';

// Fetch the quiz details
if ($s_session_id) {
    // Fetch the quiz based on the session ID
    $sql_quiz = "SELECT * FROM quizzes WHERE s_session_id = ?";
    $stmt = $connection->prepare($sql_quiz);
    $stmt->bind_param("s", $s_session_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $quiz = $result->fetch_assoc();
        $quiz_title = $quiz['quiz_title'];
        $duration = $quiz['duration'];
        $quiz_id = $quiz['quiz_id'];
    } else {
        echo "No quiz found for this session!";
        exit();
    }

    // Fetch questions for this quiz
    $sql_questions = "SELECT * FROM quiz_questions WHERE quiz_id = ?";
    $stmt_questions = $connection->prepare($sql_questions);
    $stmt_questions->bind_param("i", $quiz_id);
    $stmt_questions->execute();
    $questions_result = $stmt_questions->get_result();
    $questions = $questions_result->fetch_all(MYSQLI_ASSOC);
}

// Handle the form submission for updating quiz and questions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update quiz
    $new_quiz_title = $_POST['quiz_title'];
    $new_duration = $_POST['duration'];

    $update_quiz_sql = "UPDATE quizzes SET quiz_title = ?, duration = ? WHERE quiz_id = ?";
    $stmt_update_quiz = $connection->prepare($update_quiz_sql);
    $stmt_update_quiz->bind_param("ssi", $new_quiz_title, $new_duration, $quiz_id);
    $stmt_update_quiz->execute();

    // Update each question
    foreach ($_POST['question_text'] as $index => $question_text) {
        $question_id = $_POST['question_id'][$index];
        $answer_option_1 = $_POST['answer_option_1'][$index];
        $answer_option_2 = $_POST['answer_option_2'][$index];
        $answer_option_3 = $_POST['answer_option_3'][$index];
        $answer_option_4 = $_POST['answer_option_4'][$index];
        $correct_answer = $_POST['correct_answer'][$index];

        $update_question_sql = "UPDATE quiz_questions SET question_text = ?, answer_option_1 = ?, answer_option_2 = ?, 
                               answer_option_3 = ?, answer_option_4 = ?, correct_answer = ? WHERE question_id = ?";
        $stmt_update_question = $connection->prepare($update_question_sql);
        $stmt_update_question->bind_param("ssssssi", $question_text, $answer_option_1, $answer_option_2, 
                                          $answer_option_3, $answer_option_4, $correct_answer, $question_id);
        $stmt_update_question->execute();
    }

    echo "<script>alert('Quiz updated successfully!'); window.location.href='admin-s-view.php';</script>";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="css/admin-form.css">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Self Training Sessions</title>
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
                <li><a href="admin-home.php">Home</a></li>
                <li class="user-logout"><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </header>
    <div class="h1">
        <h1>Edit Quiz for Session: <br> <?php echo htmlspecialchars($s_session_id); ?></h1>
    </div>
    
    <div class="add-btn">
        <input type="button" id="add-question" value="Add Question">
        <input type="button" id="remove-question" value="Remove Selected Question">
    </div>

    <div class="container">
        <form action="admin-quiz-edit.php?s_session_id=<?php echo urlencode($s_session_id); ?>" method="POST" id="quiz-form">
            <div class="form-group">
                <label for="quiz_title">Quiz Title:</label>
                <input type="text" name="quiz_title" value="<?php echo htmlspecialchars($quiz_title); ?>" required>
            </div>
            <div class="form-group">
                <label for="duration">Duration (minutes):</label>
                <input type="number" name="duration" value="<?php echo htmlspecialchars($duration); ?>" required>
            </div>

            <div id="questions-container">
                <?php foreach ($questions as $index => $question): ?>
                    <div class="form-group question-item">
                        <input type="hidden" name="question_id[]" value="<?php echo $question['question_id']; ?>">
                        <h3 style="font-family: Arial, sans-serif; font-size: 20px; color: #333;">Question <?php echo $index + 1; ?>:</h3>
                        <input type="checkbox" name="selected_questions[]" value="" class="question-checkbox" style="margin-right: 10px;">
                        <textarea name="question_text[]" required><?php echo htmlspecialchars($question['question_text']); ?></textarea><br>
                        <label for="answers" style="font-weight: bold; color:#000">Answers</label><br>
                        <input type="text" name="answer_option_1[]" value="<?php echo htmlspecialchars($question['answer_option_1']); ?>" placeholder="Option 1" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
                        <input type="text" name="answer_option_2[]" value="<?php echo htmlspecialchars($question['answer_option_2']); ?>" placeholder="Option 2" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
                        <input type="text" name="answer_option_3[]" value="<?php echo htmlspecialchars($question['answer_option_3']); ?>" placeholder="Option 3" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
                        <input type="text" name="answer_option_4[]" value="<?php echo htmlspecialchars($question['answer_option_4']); ?>" placeholder="Option 4" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
                        <label for="correct_answer" style="font-weight: bold; color:#000">Correct Answer:</label>
                        <input type="number" name="correct_answer[]" value="<?php echo htmlspecialchars($question['correct_answer']); ?>" placeholder="Correct Answer (1-4)" min="1" max="4" required><br><br>
                    </div>
                <?php endforeach; ?>
            </div>
            <div class="submit-btn">
                <input type="submit" name="update-quiz" value="Update Quiz">
            </div>
            <div class="quiz-link" style="text-align:center; margin-top:20px">
                <a href="admin-s-view.php">Cancel</a>
            </div>
        </form>
    </div>

    <script>
    // Create a style element to hold CSS styles
    const style = document.createElement('style');
 
    document.head.appendChild(style);

    let questionCount = <?php echo count($questions); ?>; // Start question count based on existing questions

    document.getElementById('add-question').addEventListener('click', function() {
        const questionItem = document.createElement('div');
        questionItem.className = 'form-group question-item';

        // Apply inline styles for the question item container
        questionItem.style.border = "1px solid #ccc";
        questionItem.style.padding = "10px";
        questionItem.style.marginBottom = "15px";
        questionItem.innerHTML = `
        <h3 style="font-family: Arial, sans-serif; font-size: 20px; color: #333;">Question ${questionCount + 1}</h3>
        <input type="checkbox" name="selected_questions[]" value="" class="question-checkbox" style="margin-right: 10px;"> 
        <textarea name="question_text[]" required style="width: 100%; height: 80px; margin-bottom: 10px; border-radius: 4px; padding: 5px;"></textarea><br>
        <label for="answers" style="font-weight: bold; color:#000">Answers</label><br>
        <input type="text" name="answer_option_1[]" placeholder="Option 1" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
        <input type="text" name="answer_option_2[]" placeholder="Option 2" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
        <input type="text" name="answer_option_3[]" placeholder="Option 3" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
        <input type="text" name="answer_option_4[]" placeholder="Option 4" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
        <label for="correct_answer" style="font-weight: bold; color:#000">Correct Answer:</label>
        <input type="number" name="correct_answer[]" placeholder="Correct Answer (1-4)" min="1" max="4" required style="width: 100%; padding: 5px; border-radius: 4px; border: 1px solid #ccc;"><br>
    `;
        document.getElementById('questions-container').appendChild(questionItem);
        questionCount++; // Increment question count after adding
    });

    document.getElementById('remove-question').addEventListener('click', function() {
        const questionItems = document.querySelectorAll('.question-item');
        questionItems.forEach(item => {
            const checkbox = item.querySelector('input[type="checkbox"]');
            if (checkbox && checkbox.checked) {
                item.remove();
            }
        });
        questionCount = document.querySelectorAll('.question-item').length; // Update question count
        updateQuestionNumbers(); // Update displayed question numbers
    });

    function updateQuestionNumbers() {
        const questionItems = document.querySelectorAll('.question-item');
        questionItems.forEach((item, index) => {
            item.querySelector('h3').innerText = `Question ${index + 1}`;
        });
    }
</script>

</body>
</html>