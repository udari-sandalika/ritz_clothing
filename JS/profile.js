document.querySelectorAll('.dropdown-btn').forEach(button => {
    button.addEventListener('click', () => {
        const dropdownContent = button.nextElementSibling;
        const icon = button.querySelector('i');
        dropdownContent.classList.toggle('show');
        icon.classList.toggle('rotate'); // To rotate the icon when active
    });
});

document.addEventListener('DOMContentLoaded', function () {
    const profileImgElement = document.getElementById('profile-img');
    const gender = "<?php echo htmlspecialchars($gender); ?>"; // Assuming gender is defined in PHP
    const defaultMaleImage = 'path/to/default/male/image.jpg'; // Path to default male image
    const defaultFemaleImage = 'path/to/default/female/image.jpg'; // Path to default female image

    // Set default profile image based on gender
    if (gender === 'male') {
        profileImgElement.src = defaultMaleImage;
    } else if (gender === 'female') {
        profileImgElement.src = defaultFemaleImage;
    }
});

// Enable editing display name
function enableEdit(btn) {
    let input = btn.parentElement.querySelector('.display-name-input');
    input.removeAttribute('readonly');
    input.focus();
    btn.style.display = 'none'; // Hide the edit button
    btn.parentElement.querySelector('.save-btn').style.display = 'inline-block'; // Show the save button
}

const saveButton = document.querySelector('.save-btn');
    const imageInput = document.querySelector('input[type="file"]');

    imageInput.addEventListener('change', function() {
        if (this.files.length > 0) {
            saveButton.classList.add('active'); // Add shine effect
        } else {
            saveButton.classList.remove('active'); // Remove shine effect
        }
    });
