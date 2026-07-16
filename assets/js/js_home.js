document.addEventListener('DOMContentLoaded', function() {
    const themeToggle = document.getElementById('theme-toggle');
    const body = document.body;

    // Check for saved theme preference or default to light mode
    const currentTheme = localStorage.getItem('theme') || 'light';
    body.classList.add(currentTheme + '-theme');

    // Only add event listener if theme toggle button exists
    if (themeToggle) {
        // Update button text based on current theme
        updateButtonText(currentTheme);

        themeToggle.addEventListener('click', function() {
            const currentTheme = body.classList.contains('dark-theme') ? 'dark' : 'light';
            const newTheme = currentTheme === 'light' ? 'dark' : 'light';

            body.classList.remove(currentTheme + '-theme');
            body.classList.add(newTheme + '-theme');

            localStorage.setItem('theme', newTheme);
            updateButtonText(newTheme);
        });

        function updateButtonText(theme) {
            themeToggle.textContent = theme === 'light' ? '🌙' : '☀️';
        }
    }
});
