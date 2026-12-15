import './bootstrap';

import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import { animate } from 'motion/mini';
import { inView } from 'motion';

const root = document.documentElement;
const themeToggle = document.querySelector('[data-theme-toggle]');
const themePreference = window.matchMedia('(prefers-color-scheme: dark)');
const reducedMotionPreference = window.matchMedia('(prefers-reduced-motion: reduce)');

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
    const openLabel = navToggle.dataset.labelOpen || 'Open navigation';
    const closeLabel = navToggle.dataset.labelClose || 'Close navigation';

    navToggle.addEventListener('click', () => {
        const isOpen = siteNav.classList.toggle('is-open');

        navToggle.setAttribute('aria-expanded', String(isOpen));
        navToggle.setAttribute('aria-label', isOpen ? closeLabel : openLabel);
    });

    siteNav.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => {
            siteNav.classList.remove('is-open');
            navToggle.setAttribute('aria-expanded', 'false');
            navToggle.setAttribute('aria-label', openLabel);
        });
    });
}

// Keep motion enhancements optional and fully disabled for reduced-motion users.
let lenis = null;
let stopRevealObserver = null;

const startMotionEnhancements = () => {
    if (reducedMotionPreference.matches) {
        root.classList.remove('has-motion');
        return;
    }

    root.classList.add('has-motion');

    if (!lenis) {
        lenis = new Lenis({
            autoRaf: true,
            anchors: true,
        });
    }

    if (!stopRevealObserver) {
        stopRevealObserver = inView(
            '[data-reveal]',
            (element) => {
                animate(
                    element,
                    {
                        opacity: [0, 1],
                        y: [20, 0],
                    },
                    {
                        duration: 0.68,
                        ease: [0.22, 1, 0.36, 1],
                    },
                );
            },
            {
                amount: 0.12,
                margin: '0px 0px -36px 0px',
            },
        );
    }
};

const stopMotionEnhancements = () => {
    root.classList.remove('has-motion');

    if (stopRevealObserver) {
        stopRevealObserver();
        stopRevealObserver = null;
    }

    if (lenis) {
        lenis.destroy();
        lenis = null;
    }

    document.querySelectorAll('[data-reveal]').forEach((element) => {
        element.style.removeProperty('opacity');
        element.style.removeProperty('transform');
    });
};

startMotionEnhancements();
reducedMotionPreference.addEventListener('change', (event) => {
    if (event.matches) {
        stopMotionEnhancements();
    } else {
        startMotionEnhancements();
    }
});
