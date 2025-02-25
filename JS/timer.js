document.addEventListener('DOMContentLoaded', function() {
    // Check if the timer element exists
    const timerElement = document.getElementById('timer');
    if (!timerElement) {
        console.error("Timer element not found!");
        return;
    }

    // Manually set the countdown duration in seconds (5 minutes = 300 seconds)
    let timeLeft = 300; // 5 minutes

    // Function to update the countdown timer
    function updateTimer() {
        let minutes = Math.floor(timeLeft / 60); // Calculate minutes
        let seconds = timeLeft % 60; // Calculate remaining seconds

        // Add leading zero to seconds if less than 10
        seconds = seconds < 10 ? '0' + seconds : seconds;

        // Update the display
        timerElement.textContent = `Time left: ${minutes}:${seconds}`;

        // If time reaches 0, stop the countdown
        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            timerElement.textContent = "Time's up!";
        } else {
            timeLeft--; // Decrease time by 1 second
        }
    }

    // Start the timer
    const timerInterval = setInterval(updateTimer, 1000);
});