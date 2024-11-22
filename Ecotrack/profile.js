$(document).ready(function () {
    const levelBar = document.querySelector('.level-bar');
    const levelText = document.querySelector('.level-text');

    function setLevel(percentage) {
        if (percentage < 0) percentage = 0;
        if (percentage > 100) percentage = 100;
        levelBar.style.width = percentage + '%';
        levelText.textContent = `Level: ${percentage}%`;
    }

    // Example usage
    setTimeout(() => setLevel(75), 1000);
});