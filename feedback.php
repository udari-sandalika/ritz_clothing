<?php 
session_start();
include 'db.php';

// Ensure user is logged in
if (!isset($_SESSION['login_user'])) {
    header("Location: login.php");
    exit();
}
$emp_id = $_SESSION['login_user'];

// Fetch display name from the database
$sql = "SELECT display_name FROM employee_details WHERE emp_id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("s", $emp_id); // emp_id is varchar, treated as string
$stmt->execute();
$result = $stmt->get_result();
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $display_name = htmlspecialchars($row['display_name']);
} else {
    $display_name = "User";
}

// Fetch the p_session_id (Ensure you are retrieving it properly. For example, it could come from session, URL, or DB)
if (isset($_GET['p_session_id'])) {
    $p_session_id = $_GET['p_session_id'];
} else {
    // Handle the case when it's not provided, either set a default or show an error
    $p_session_id = null; // Or fetch from database if needed
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate inputs
    $question1 = intval($_POST['question1']);
    $question2 = intval($_POST['question2']);
    $question3 = intval($_POST['question3']);
    $question4 = intval($_POST['question4']);
    $question5 = intval($_POST['question5']);
    $question6 = intval($_POST['question6']);
    $question7 = intval($_POST['question7']);
    $question8 = intval($_POST['question8']);
    $question9 = intval($_POST['question9']);
    $comment = mysqli_real_escape_string($connection, $_POST['comment']);
    
    // Ensure p_session_id is set during form submission
    $p_session_id = $_POST['p_session_id'];

    if ($p_session_id) {
        // Insert feedback using prepared statements
        $sql = "INSERT INTO feedback (emp_id, p_session_id, question1, question2, question3, question4, question5, question6, question7, question8, question9, comment, feedback_date)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
        $stmt = $connection->prepare($sql);

        // Bind parameters, treat emp_id and p_session_id as strings
        $stmt->bind_param("ssiiiiiiiiis", $emp_id, $p_session_id, $question1, $question2, $question3, $question4, $question5, $question6, $question7, $question8, $question9, $comment);

        if ($stmt->execute()) {
            header("Location: feedback-success.php?status=success");
        } else {
            header("Location: feedback-success.php?status=failure");
        }
        exit();
    } else {
        // Handle case where p_session_id is missing
        echo "p_session_id is missing!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="css/feedback.css?v=1.1" />
    <title>Feedback Form - Ritz Training & Development</title>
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
        <h2>Post Training Evaluation</h2>
        <form action="feedback.php" method="POST">
            <!-- Include p_session_id in the hidden input field -->
            <input type="hidden" name="p_session_id" value="<?php echo htmlspecialchars($p_session_id); ?>" readonly required>
            
            <label for="emp_id">Employee ID:</label>
            <input type="text" id="emp_id" name="emp_id" value="<?php echo htmlspecialchars($emp_id); ?>" readonly required>
            
            <label for="name">Employee Name:</label>
            <input type="text" id="emp_name" name="emp_name" placeholder="Enter your name here" required>
            
            <label for="position">Position:</label>
            <select id="position" name="position" required>
                <option value="" disabled selected>Select your position here</option>
                <option value="Manager">Manager</option>
                <option value="Team Leader">Team Leader</option>
                <option value="Employee">Employee</option>
            </select>

            <label>Please rate the program as per the following scales:</label>
            <div class="rating">
            <ul type ="none">
                <li><span>1 - Strongly Disagree</span></li>
                <li><span>2 - Disagree</span></li>
                <li><span>3 - Neutral</span></li>
                <li><span>4 - Agree</span></li>
                <li><span>5 - Strongly Agree</span></li>
            </div>

            <ol>
                <li><label for="question1" class="q1">Is this content of the course was adequate for you to reach expected outcomes?</label></li>
                <div class="rating">
                    <span>Strongly Disagree</span>
                        <input type="radio" id="rate1_q1" name="question1" value="1" required>
                        <label for="rate1_q1">1</label>

                        <input type="radio" id="rate2_q1" name="question1" value="2">
                        <label for="rate2_q1">2</label>

                        <input type="radio" id="rate3_q1" name="question1" value="3">
                        <label for="rate3_q1">3</label>

                        <input type="radio" id="rate4_q1" name="question1" value="4">
                        <label for="rate4_q1">4</label>

                        <input type="radio" id="rate5_q1" name="question1" value="5">
                        <label for="rate5_q1">5</label>
                    <span>Strongly Agree</span>
                </div>

                <li><label for="question2" class="q2">Is trainer's language was clear and audible?</label></li>
                <div class="rating">
                    <span>Strongly Disagree</span>
                        <input type="radio" id="rate1_q2" name="question2" value="1" required>
                        <label for="rate1_q2">1</label>

                        <input type="radio" id="rate2_q2" name="question2" value="2">
                        <label for="rate2_q2">2</label>

                        <input type="radio" id="rate3_q2" name="question2" value="3">
                        <label for="rate3_q2">3</label>

                        <input type="radio" id="rate4_q2" name="question2" value="4">
                        <label for="rate4_q2">4</label>

                        <input type="radio" id="rate5_q2" name="question2" value="5">
                        <label for="rate5_q2">5</label>
                    <span>Strongly Agree</span>
                </div>

                <li><label for="question3" class="q3"> Is trainer encouraged questions and maintained the interest of the participants?</label></li>
                <div class="rating">
                    <span>Strongly Disagree</span>
                        <input type="radio" id="rate1_q3" name="question3" value="1" required>
                        <label for="rate1_q3">1</label>

                        <input type="radio" id="rate2_q3" name="question3" value="2">
                        <label for="rate2_q3">2</label>

                        <input type="radio" id="rate3_q3" name="question3" value="3">
                        <label for="rate3_q3">3</label>

                        <input type="radio" id="rate4_q3" name="question3" value="4">
                        <label for="rate4_q3">4</label>

                        <input type="radio" id="rate5_q3" name="question3" value="5">
                        <label for="rate5_q3">5</label>
                    <span>Strongly Agree</span>
                </div>

                <li><label for="question4" class="q4">Are there new learnings from the program?</label></li>
                <div class="rating">
                    <span>Strongly Disagree</span>
                        <input type="radio" id="rate1_q4" name="question4" value="1" required>
                        <label for="rate1_q4">1</label>

                        <input type="radio" id="rate2_q4" name="question4" value="2">
                        <label for="rate2_q4">2</label>

                        <input type="radio" id="rate3_q4" name="question4" value="3">
                        <label for="rate3_q4">3</label>

                        <input type="radio" id="rate4_q4" name="question4" value="4">
                        <label for="rate4_q4">4</label>

                        <input type="radio" id="rate5_q4" name="question4" value="5">
                        <label for="rate5_q4">5</label>
                    <span>Strongly Agree</span>
                </div>

                <li><label for="question5" class="q5">Are course materials clear, and understandable and assisted us to learn better?</label></li>
                <div class="rating">
                    <span>Strongly Disagree</span>
                        <input type="radio" id="rate1_q5" name="question5" value="1" required>
                        <label for="rate1_q5">1</label>

                        <input type="radio" id="rate2_q5" name="question5" value="2">
                        <label for="rate2_q5">2</label>

                        <input type="radio" id="rate3_q5" name="question5" value="3">
                        <label for="rate3_q5">3</label>

                        <input type="radio" id="rate4_q5" name="question5" value="4">
                        <label for="rate4_q5">4</label>

                        <input type="radio" id="rate5_q5" name="question5" value="5">
                        <label for="rate5_q5">5</label>
                    <span>Strongly Agree</span>
                </div>

                <li><label for="question6" class="q6">Are you committed to apply the new knowledge/skills gained in your workplace?</label></li>
                <div class="rating">
                    <span>Strongly Disagree</span>
                        <input type="radio" id="rate1_q6" name="question6" value="1" required>
                        <label for="rate1_q6">1</label>

                        <input type="radio" id="rate2_q6" name="question6" value="2">
                        <label for="rate2_q6">2</label>

                        <input type="radio" id="rate3_q6" name="question6" value="3">
                        <label for="rate3_q6">3</label>

                        <input type="radio" id="rate4_q6" name="question6" value="4">
                        <label for="rate4_q6">4</label>

                        <input type="radio" id="rate5_q6" name="question6" value="5">
                        <label for="rate5_q6">5</label>
                    <span>Strongly Agree</span>
                </div>

                <li><label for="question7" class="q7">Are you satisfied with the facilities provided (Refreshments, Lecture room &, etc.) during training?</label></li>
                <div class="rating">
                    <span>Strongly Disagree</span>
                        <input type="radio" id="rate1_q7" name="question7" value="1" required>
                        <label for="rate1_q7">1</label>

                        <input type="radio" id="rate2_q7" name="question7" value="2">
                        <label for="rate2_q7">2</label>

                        <input type="radio" id="rate3_q7" name="question7" value="3">
                        <label for="rate3_q7">3</label>

                        <input type="radio" id="rate4_q7" name="question7" value="4">
                        <label for="rate4_q7">4</label>

                        <input type="radio" id="rate5_q7" name="question7" value="5">
                        <label for="rate5_q7">5</label>
                    <span>Strongly Agree</span>
                </div>

                <li><label for="question8" class="q8">Is this overall program was up to the standards?</label></li>
                <div class="rating">
                    <span>Strongly Disagree</span>
                        <input type="radio" id="rate1_q8" name="question8" value="1" required>
                        <label for="rate1_q8">1</label>

                        <input type="radio" id="rate2_q8" name="question8" value="2">
                        <label for="rate2_q8">2</label>

                        <input type="radio" id="rate3_q8" name="question8" value="3">
                        <label for="rate3_q8">3</label>

                        <input type="radio" id="rate4_q8" name="question8" value="4">
                        <label for="rate4_q8">4</label>

                        <input type="radio" id="rate5_q8" name="question8" value="5">
                        <label for="rate5_q8">5</label>
                    <span>Strongly Agree</span>
                </div>

                <li><label for="question9" class="q9"> Do you recommend this program to others?</label></li>
                <div class="rating">
                    <span>Strongly Disagree</span>
                        <input type="radio" id="rate1_q9" name="question9" value="1" required>
                        <label for="rate1_q9">1</label>

                        <input type="radio" id="rate2_q9" name="question9" value="2">
                        <label for="rate2_q9">2</label>

                        <input type="radio" id="rate3_q9" name="question9" value="3">
                        <label for="rate3_q9">3</label>

                        <input type="radio" id="rate4_q9" name="question9" value="4">
                        <label for="rate4_q9">4</label>

                        <input type="radio" id="rate5_q9" name="question9" value="5">
                        <label for="rate5_q9">5</label>
                    <span>Strongly Agree</span>
                </div>
           </ol>

           <label for="comment">Any Comments or Suggestions</label>
           <textarea id="comment" name="comment" rows="5" cols="50" placeholder="Enter your comments here" required></textarea>

           <div class="submit-btn">
              <input type="submit" value="Submit Feedback">
              <input type="reset" value="Clear Form">
           </div>

        </form>
    </div>
    <footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>

