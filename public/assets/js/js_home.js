

// Dark mode toggle
const toggleBtn = document.getElementById('theme-toggle');
function applyTheme() {
  if (localStorage.getItem('theme') === 'dark') {
    document.body.classList.add('dark');
    toggleBtn.textContent = '☀️';
  } else {
    document.body.classList.remove('dark');
    toggleBtn.textContent = '🌙';
  }
}
toggleBtn.addEventListener('click', () => {
  const current = localStorage.getItem('theme');
  localStorage.setItem('theme', current === 'dark' ? 'light' : 'dark');
  applyTheme();
});
applyTheme();

