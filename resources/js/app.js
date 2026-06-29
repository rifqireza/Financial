const themeToggle = document.getElementById('theme-toggle');
const themeToggleLabel = document.getElementById('theme-toggle-label');
const themeToggleIcon = document.getElementById('theme-toggle-icon');

const setTheme = (theme) => {
    const dark = theme === 'dark';

    document.documentElement.classList.toggle('dark', dark);
    localStorage.setItem('theme', theme);

    if (themeToggle) {
        themeToggle.setAttribute('aria-pressed', dark ? 'true' : 'false');
    }

    if (themeToggleLabel) {
        themeToggleLabel.textContent = dark ? 'Light mode' : 'Dark mode';
    }

    if (themeToggleIcon) {
        themeToggleIcon.textContent = dark ? '☀️' : '🌙';
    }
};

const getInitialTheme = () => {
    const storedTheme = localStorage.getItem('theme');
    if (storedTheme === 'dark' || storedTheme === 'light') {
        return storedTheme;
    }

    return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
};

if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        const nextTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';
        setTheme(nextTheme);
    });
}

setTheme(getInitialTheme());

