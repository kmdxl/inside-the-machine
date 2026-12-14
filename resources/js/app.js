import './bootstrap';

const root = document.documentElement;
const themeToggle = document.querySelector('[data-theme-toggle]');
const themePreference = window.matchMedia('(prefers-color-scheme: dark)');

const readSavedTheme = () => {
    try {
        const saved = localStorage.getItem('itm-theme');

        return saved === 'dark' || saved === 'light' ? saved : null;
    } catch {
        return null;
    }
};

const setTheme = (theme, persist = false) => {
    root.dataset.theme = theme;

    if (themeToggle) {
        const nextTheme = theme === 'dark' ? 'light' : 'dark';
        themeToggle.setAttribute('aria-label', 'Switch to ' + nextTheme + ' theme');
        themeToggle.setAttribute('title', 'Switch to ' + nextTheme + ' theme');
    }

    if (persist) {
        try {
            localStorage.setItem('itm-theme', theme);
        } catch {
            // The selected theme still applies for the current page.
        }
    }
};

if (themeToggle) {
    themeToggle.addEventListener('click', () => {
        setTheme(root.dataset.theme === 'dark' ? 'light' : 'dark', true);
    });
}

themePreference.addEventListener('change', (event) => {
    if (!readSavedTheme()) {
        setTheme(event.matches ? 'dark' : 'light');
    }
});

const navToggle = document.querySelector('[data-nav-toggle]');
const siteNav = document.querySelector('[data-site-nav]');

if (navToggle && siteNav) {
    navToggle.addEventListener('click', () => {
        const isOpen = siteNav.classList.toggle('is-open');

        navToggle.setAttribute('aria-expanded', String(isOpen));
        navToggle.setAttribute('aria-label', isOpen ? 'Close navigation' : 'Open navigation');
    });

    siteNav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            siteNav.classList.remove('is-open');
            navToggle.setAttribute('aria-expanded', 'false');
            navToggle.setAttribute('aria-label', 'Open navigation');
        });
    });
}
