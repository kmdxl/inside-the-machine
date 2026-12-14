<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', 'A considered field guide to the hardware that makes a computer work.')">
    <meta name="theme-color" content="#101820">
    <title>@yield('title', 'Hardware field guide') | Inside the Machine</title>

    <script>
        (() => {
            const root = document.documentElement;

            try {
                const saved = localStorage.getItem('itm-theme');
                const systemPrefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
                root.dataset.theme = saved === 'light' || saved === 'dark'
                    ? saved
                    : (systemPrefersDark ? 'dark' : 'light');
            } catch {
                root.dataset.theme = 'dark';
            }
        })();
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to content</a>

    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Inside the Machine home">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40" fill="none">
                        <path d="M20 3.5 33.5 11.25v17.5L20 36.5 6.5 28.75v-17.5L20 3.5Z" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M20 11v18M11.75 15.75h16.5M11.75 24.25h16.5" stroke="currentColor" stroke-width="1.2"/>
                        <circle cx="20" cy="20" r="4.25" fill="currentColor"/>
                    </svg>
                </span>
                <span class="brand-copy">
                    <span class="brand-name">Inside the Machine</span>
                    <span class="brand-caption">HARDWARE FIELD GUIDE</span>
                </span>
            </a>

            <button class="nav-toggle" type="button" data-nav-toggle aria-controls="primary-navigation" aria-expanded="false" aria-label="Open navigation">
                <span></span>
                <span></span>
            </button>

            <nav class="site-nav" id="primary-navigation" data-site-nav aria-label="Primary navigation">
                <a href="{{ route('home') }}" @class(['nav-link', 'is-active' => request()->routeIs('home')])>Overview</a>
                <a href="{{ route('components.index') }}" @class(['nav-link', 'is-active' => request()->routeIs('components.*')])>Components</a>
                <a href="{{ route('about') }}" @class(['nav-link', 'is-active' => request()->routeIs('about')])>About</a>
                <button class="theme-toggle" type="button" data-theme-toggle aria-label="Switch color theme" title="Switch color theme">
                    <svg class="theme-icon theme-icon--sun" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="3.5" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M12 2v2.25M12 19.75V22M4.93 4.93l1.6 1.6m10.94 10.94 1.6 1.6M2 12h2.25m15.5 0H22M4.93 19.07l1.6-1.6M17.47 6.53l1.6-1.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                    </svg>
                    <svg class="theme-icon theme-icon--moon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M19.5 15.2A8 8 0 0 1 8.8 4.5 8.25 8.25 0 1 0 19.5 15.2Z" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"/>
                    </svg>
                </button>
            </nav>
        </div>
    </header>

    <main id="main-content">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="shell footer-inner">
            <a class="footer-brand" href="{{ route('home') }}">INSIDE THE MACHINE<span> / FIELD GUIDE 001</span></a>
            <p>Understand the parts. Understand the whole.</p>
            <a class="footer-top" href="#main-content">Back to top ↑</a>
        </div>
    </footer>
</body>
</html>
