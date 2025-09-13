   
document.addEventListener('DOMContentLoaded', function() {
    // Checkbox show/hide functionality
    const toggleCheckbox = document.getElementById('toggleCheckbox');
    const checkboxContent = document.getElementById('checkboxContent');

    toggleCheckbox.addEventListener('change', function() {
        if (toggleCheckbox.checked) {
            checkboxContent.classList.remove('hidden');
        } else {
            checkboxContent.classList.add('hidden');
        }
    });

    // Radio button show/hide functionality
    const radioShow = document.getElementById('radioShow');
    const radioHide = document.getElementById('radioHide');
    const radioContent = document.getElementById('radioContent');

    function updateRadioContent() {
        if (radioShow.checked) {
            radioContent.classList.remove('hidden');
        } else {
            radioContent.classList.add('hidden');
        }
    }

    radioShow.addEventListener('change', updateRadioContent);
    radioHide.addEventListener('change', updateRadioContent);

    // Initialize the display based on the initial state
    updateRadioContent();
});

