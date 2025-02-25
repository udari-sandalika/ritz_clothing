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

// Fetch the training sessions from the database
$trainings_query = "SELECT * FROM s_training";
$trainings_result = mysqli_query($connection, $trainings_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Self Training Sessions - Ritz Training & Development</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous"/>
    <link rel="stylesheet" href="css/login.css?v=1.0" />
    <link rel="stylesheet" href="css/training.css?v=1.1"/>
    <link rel="stylesheet" href="css/quiz-form.css?v=1.1"/>
    <script src="js/popup.js" defer></script>
    <style>
        .hidden {
            display: none;
        }
    </style>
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

<div class="training-box" id="training-box">
    <div class="training-content">
        <h2>Self Training Sessions</h2>
    </div>
</div>

<!-- Products -->
<div class="products-container" id="products-container">
    <?php
    if ($trainings_result && mysqli_num_rows($trainings_result) > 0) {
        while ($training = mysqli_fetch_assoc($trainings_result)) {
            echo '<div class="product" data-name="p-' . $training['s_session_id'] . '">';
            echo '<h3>' . htmlspecialchars($training['session_name']) . '</h3>';
            echo '</div>';
        }
    } else {
        echo '<p>No training sessions available at the moment.</p>';
    }
    ?>
</div>

<div id="hidden-video-section" class="products-preview" style="display: none;">
    <?php
    if ($trainings_result && mysqli_num_rows($trainings_result) > 0) {
        mysqli_data_seek($trainings_result, 0); // Reset the pointer for the second loop
        while ($training = mysqli_fetch_assoc($trainings_result)) {
            echo '<div class="preview" data-target="p-' . $training['s_session_id'] . '">';
            echo '<i class="fas fa-times"></i>';
            echo '<h3>' . htmlspecialchars($training['session_name']) . '</h3>';
            echo '<h2>' . htmlspecialchars($training['preview_title']) . '</h2>';
            echo '<p>' . htmlspecialchars($training['preview_description']) . '</p>';
            echo '<ul type="circle">';
            echo '<li>' . htmlspecialchars($training['preview_content']) . '</li>';
            echo '</ul>';
            echo '<div class="buttons">';
            echo '<button class="watch-video" data-video-url="' . htmlspecialchars($training['video_url']) . '">Watch Video</button>';
            echo '<button class="attempt-quiz" onclick="startQuiz(\'' . htmlspecialchars($training['s_session_id']) . '\')">Attempt Quiz</button>';
            echo '</div>';
            echo '</div>';
        }
    } else {
        echo '<p>No training sessions available at the moment.</p>';
    }
    ?>
</div>

<!-- Modal for video player -->
<div id="video-modal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <iframe id="video-iframe" width="560" height="315" src="" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
    </div>
</div>

<script>
function startQuiz(s_session_id) {
    // Redirect to the quiz page
    window.location.href = `quiz.php?s_session_id=${s_session_id}`;
}

// YouTube API Key (keep it secure)
const apiKey = 'YOUR_API_KEY'; // Replace with your YouTube API key

// Get all products
const products = document.querySelectorAll('.product');

// Loop through each product and fetch YouTube data
products.forEach(product => {
    const videoId = product.getAttribute('data-video-id');
    if (videoId) { // Ensure there's a valid video ID
        const apiUrl = `https://www.googleapis.com/youtube/v3/videos?id=${videoId}&key=${apiKey}&part=snippet`;

        // Fetch video data from YouTube API
        fetch(apiUrl)
            .then(response => response.json())
            .then(data => {
                const videoData = data.items[0].snippet;

                // Set video thumbnail as background
                const thumbnailUrl = videoData.thumbnails.high.url;
                const title = videoData.title;

                // Create an image element for the thumbnail
                const imgElement = document.createElement('img');
                imgElement.src = thumbnailUrl;
                imgElement.alt = title;

                // Append image to product
                product.insertBefore(imgElement, product.querySelector('.product-overlay'));
            })
            .catch(error => console.error('Error fetching YouTube data:', error));
    }
});

document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('video-modal');
    const iframe = document.getElementById('video-iframe');
    const closeBtn = document.querySelector('.close');
    const watchButtons = document.querySelectorAll('.watch-video');

    // Function to open the modal and play the video
    function openModal(videoUrl) {
        const videoId = extractYouTubeID(videoUrl);
        if (videoId) {
            iframe.src = `https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0`; // Autoplay enabled
            modal.style.display = 'block';
        } else {
            console.error('Invalid YouTube video URL.');
        }
    }

    // Function to close the modal
    function closeModal() {
        modal.style.display = 'none';
        iframe.src = ''; // Stop video playback when closing
    }

    // Event listener for watch video buttons
    watchButtons.forEach(button => {
        button.addEventListener('click', () => {
            const videoUrl = button.getAttribute('data-video-url');
            openModal(videoUrl);
        });
    });

    // Event listener for closing the modal
    closeBtn.addEventListener('click', closeModal);

    // Close the modal if the user clicks outside of the modal content
    window.addEventListener('click', (event) => {
        if (event.target === modal) {
            closeModal();
        }
    });
});

// Function to extract YouTube video ID from the URL
function extractYouTubeID(url) {
    const regExp = /(?:youtube\.com\/(?:[^\/\n\s]+\/\S+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([a-zA-Z0-9_-]{11})/;
    const match = url.match(regExp);
    return match ? match[1] : null;
}
</script>
<footer>
        <div class="footer-content">
            <p>&copy; <?php echo date("Y"); ?> Ritz Training & Development. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
