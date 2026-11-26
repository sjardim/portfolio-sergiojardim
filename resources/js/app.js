/*
 * The mobile menu, and the theme controls: the site follows the system's light or dark mode until
 * the visitor chooses, and the choice is kept in this browser (the layout's <head> applies it
 * before the first paint). Storage can be refused; the switch then lasts for the page only.
 */
const menuButton = document.getElementById('menu-btn');
const menu = document.getElementById('mobile-menu');

menuButton?.addEventListener('click', () => {
    const isOpen = menuButton.getAttribute('aria-expanded') === 'true';
    menuButton.setAttribute('aria-expanded', String(!isOpen));
    menu.classList.toggle('hidden', isOpen);
    menu.classList.toggle('grid', !isOpen);
});

const root = document.documentElement;
const darkQuery = matchMedia('(prefers-color-scheme: dark)');
const isDark = () => (root.dataset.theme || (darkQuery.matches ? 'dark' : 'light')) === 'dark';

function syncToggles() {
    document.querySelectorAll('[data-theme-label]').forEach((label) => {
        label.textContent = isDark() ? label.dataset.light : label.dataset.dark;
    });
    document.querySelectorAll('[data-theme-set]').forEach((button) => {
        button.setAttribute('aria-pressed', String((button.dataset.themeSet === 'dark') === isDark()));
    });
}

function setTheme(theme) {
    root.dataset.theme = theme;

    try {
        localStorage.setItem('theme', theme);
    } catch {
        // Nowhere to keep it: the next page follows the system again.
    }

    syncToggles();
}

// The text switch in the mobile menu flips the mode; the squares in the header pick one.
document.querySelectorAll('[data-theme-toggle]').forEach((button) => button.addEventListener('click', () => setTheme(isDark() ? 'light' : 'dark')));
document.querySelectorAll('[data-theme-set]').forEach((button) => button.addEventListener('click', () => setTheme(button.dataset.themeSet)));

darkQuery.addEventListener('change', syncToggles);
syncToggles();
