<?php
session_start();
include 'db.php';

// Ensure session ID is carried over
if (!isset($_SESSION['s_session_id'])) {
    header('Location: admin-s-add.php');
    exit();
}

$s_session_id = $_SESSION['s_session_id'];

if (isset($_POST['create_quiz'])) {
    $quiz_title = $_POST['quiz_title'];
    $duration = $_POST['duration'];

    // Insert quiz into 'quizzes' table
    $sql_quiz = "INSERT INTO quizzes (s_session_id, quiz_title, duration) VALUES (?, ?, ?)";
    $stmt_quiz = $connection->prepare($sql_quiz);
    $stmt_quiz->bind_param("ssi", $s_session_id, $quiz_title, $duration);

    if ($stmt_quiz->execute()) {
        $quiz_id = $connection->insert_id; // Get the newly created quiz ID

        // Ensure question_text is an array and has elements
        if (!empty($_POST['question_text']) && is_array($_POST['question_text'])) {
            for ($i = 0; $i < count($_POST['question_text']); $i++) {
                // Validate that each question has all required fields
                if (!empty($_POST['question_text'][$i]) &&
                    !empty($_POST['answer_option_1'][$i]) &&
                    !empty($_POST['answer_option_2'][$i]) &&
                    !empty($_POST['answer_option_3'][$i]) &&
                    !empty($_POST['answer_option_4'][$i]) &&
                    isset($_POST['correct_answer'][$i])) {

                    $question_text = $_POST['question_text'][$i];
                    $answer_option_1 = $_POST['answer_option_1'][$i];
                    $answer_option_2 = $_POST['answer_option_2'][$i];
                    $answer_option_3 = $_POST['answer_option_3'][$i];
                    $answer_option_4 = $_POST['answer_option_4'][$i];
                    $correct_answer = $_POST['correct_answer'][$i];

                    $sql_question = "INSERT INTO quiz_questions (quiz_id, question_text, answer_option_1, answer_option_2, answer_option_3, answer_option_4, correct_answer)
                                     VALUES (?, ?, ?, ?, ?, ?, ?)";
                    $stmt_question = $connection->prepare($sql_question);
                    $stmt_question->bind_param("isssssi", $quiz_id, $question_text, $answer_option_1, $answer_option_2, $answer_option_3, $answer_option_4, $correct_answer);
                    $stmt_question->execute();
                }
            }
        }
        echo "<script>alert('Quiz and questions created successfully!'); window.location.href='admin-s-view.php';</script>";
    } else {
        echo "Error: " . $stmt_quiz->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" 
    integrity="sha512-SnH5WK+bZxgPHs44uWIX+LLJAJ9/2PkPKZ5QiAj6Ta86w+fsb2TkcmfRyVX3pBnMFcV7oQPJkl9QevSCWr3W6A==" 
    crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/login.css">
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
        <h1>Create Quiz for Session: <br> <?php echo htmlspecialchars($s_session_id); ?></h1>
    </div>
    
    <div class="add-btn">
        <input type="button" id="add-question" value="Add Question">
        <input type="button" id="remove-question" value="Remove Selected Question">
    </div>

    <div class="container">
        <form action="admin-quiz-add.php" method="POST">
            <div class="form-group">
                <label for="quiz_title">Quiz Title:</label>
                <input type="text" name="quiz_title" required>
            </div>
            <div class="form-group">
                <label for="duration">Duration (minutes):</label>
                <input type="number" name="duration" required>
            </div>
            
            <div id="questions-container"></div>

            <div class="submit-btn">
                <input type="submit" name="create_quiz" value="Create Quiz">
            </div>           
        </form>
    </div>

    <script>
let questionCount = 0; // Start question count from 0

document.getElementById('add-question').addEventListener('click', function() {
    // Get selected checkbox
    const checkboxes = document.querySelectorAll('.question-checkbox');
    let selectedIndex = null; // To keep track of where to insert the new question

    checkboxes.forEach(function(checkbox, index) {
        if (checkbox.checked) {
            selectedIndex = index; // Capture the index of the selected checkbox
        }
    });

    // Create a new question item
    const questionItem = document.createElement('div');
    questionItem.className = 'question-item';
    questionItem.id = 'question-' + questionCount;
    
    // Apply inline styles for the question item container
    questionItem.style.border = "1px solid #ccc";
    questionItem.style.padding = "10px";
    questionItem.style.marginBottom = "15px";
    
    questionItem.innerHTML = `
        <h3 style="font-family: Arial, sans-serif; font-size: 20px; color: #333;">Question ${questionCount + 1}</h3>
        <input type="checkbox" name="selected_questions[]" value="${questionCount}" class="question-checkbox" style="margin-right: 10px;"> 
        <textarea name="question_text[${questionCount}]" required style="width: 100%; height: 80px; margin-bottom: 10px; border-radius: 4px; padding: 5px;"></textarea><br>
        <label for="answers" style="font-weight: bold;">Answers</label><br>
        <input type="text" name="answer_option_1[${questionCount}]" placeholder="Option 1" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
        <input type="text" name="answer_option_2[${questionCount}]" placeholder="Option 2" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
        <input type="text" name="answer_option_3[${questionCount}]" placeholder="Option 3" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
        <input type="text" name="answer_option_4[${questionCount}]" placeholder="Option 4" required style="width: 100%; padding: 5px; margin-bottom: 10px; border-radius: 4px; border: 1px solid #ccc;"><br>
        <label for="correct_answer" style="font-weight: bold;">Correct Answer:</label>
        <input type="number" name="correct_answer[${questionCount}]" placeholder="Correct Answer (1-4)" min="1" max="4" required style="width: 100%; padding: 5px; border-radius: 4px; border: 1px solid #ccc;"><br>
    `;
    
    // Insert the new question below the selected question if one is selected
    if (selectedIndex !== null) {
        const selectedQuestion = document.getElementById('question-' + selectedIndex);
        selectedQuestion.insertAdjacentElement('afterend', questionItem);
    } else {
        document.getElementById('questions-container').appendChild(questionItem);
    }

    questionCount++; // Increment after adding the question
    updateQuestionNumbers(); // Update question numbers
});

document.getElementById('remove-question').addEventListener('click', function() {
    const checkboxes = document.querySelectorAll('.question-checkbox');
    let selected = false;

    checkboxes.forEach(function(checkbox) {
        if (checkbox.checked) {
            const questionId = checkbox.value;
            document.getElementById('question-' + questionId).remove();
            selected = true;
        }
    });

    if (!selected) {
        alert('Please select a question to remove first.');
    } else {
        updateQuestionNumbers(); // Update numbers after removal
    }
});

// Function to update the question numbers after adding/removing questions
function updateQuestionNumbers() {
    const questionItems = document.querySelectorAll('.question-item');
    questionCount = 0; // Reset question count
    questionItems.forEach(function(item, index) {
        const questionHeader = item.querySelector('h3');
        questionHeader.textContent = `Question ${index + 1}`;
        item.id = 'question-' + index; // Update the id
        const checkbox = item.querySelector('.question-checkbox');
        checkbox.value = index; // Update the checkbox value
        questionCount++; // Update the count for next added question
    });
}

// Check if questions exist before submitting the form
document.querySelector('form').addEventListener('submit', function(e) {
    const questionsContainer = document.getElementById('questions-container');
    if (questionsContainer.children.length === 0) {
        e.preventDefault(); // Prevent form submission
        alert('Please add questions before creating the quiz.');
    }
});

</script>


</body>
</html>