// script.js
function closeAlert() {
    var alertMessages = document.querySelectorAll('.alert-message');
    var overlay = document.getElementById('overlay');
    alertMessages.forEach(function(alert) {
        if (alert) {
            alert.style.display = 'none';
        }
    });
    if (overlay) {
        overlay.style.display = 'none';
    }
}

window.onload = function() {
    var alertMessages = document.querySelectorAll('.alert-message');
    var overlay = document.getElementById('overlay');
    if (alertMessages.length > 0 && overlay) {
        overlay.style.display = 'block'; // Show the overlay when the page loads if there's any alert message
    }
};
