<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->isLocale('ar') ? 'rtl' : 'ltr' }}" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="@yield('meta_description', __('ui.home.meta'))">
    <meta name="theme-color" content="#101820">
    <title>@yield('title', __('ui.home.title')) | Inside the Machine</title>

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
    <a class="skip-link" href="#main-content">{{ __('ui.brand.skip') }}</a>

    <header class="site-header">
        <div class="shell header-inner">
            <a class="brand" href="{{ route('home') }}" aria-label="Inside the Machine">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 40 40" fill="none">
                        <path d="M20 3.5 33.5 11.25v17.5L20 36.5 6.5 28.75v-17.5L20 3.5Z" stroke="currentColor" stroke-width="1.5"/>
                        <path d="M20 11v18M11.75 15.75h16.5M11.75 24.25h16.5" stroke="currentColor" stroke-width="1.2"/>
                        <circle cx="20" cy="20" r="4.25" fill="currentColor"/>
                    </svg>
                </span>
                <span class="brand-copy">
                    <span class="brand-name">Inside the Machine</span>
                    <span class="brand-caption">{{ __('ui.brand.tagline') }}</span>
                </span>
            </a>

            <button class="nav-toggle" type="button" data-nav-toggle aria-controls="primary-navigation" aria-expanded="false" aria-label="{{ __('ui.nav.open') }}" data-label-open="{{ __('ui.nav.open') }}" data-label-close="{{ __('ui.nav.close') }}">
                <span></span>
                <span></span>
            </button>

            <nav class="site-nav" id="primary-navigation" data-site-nav aria-label="{{ __('ui.nav.overview') }}">
                <a href="{{ route('home') }}" @class(['nav-link', 'is-active' => request()->routeIs('home')])>{{ __('ui.nav.overview') }}</a>
                <a href="{{ route('components.index') }}" @class(['nav-link', 'is-active' => request()->routeIs('components.*')])>{{ __('ui.nav.components') }}</a>
                <a href="{{ route('about') }}" @class(['nav-link', 'is-active' => request()->routeIs('about')])>{{ __('ui.nav.about') }}</a>

                <div class="language-switch" role="group" aria-label="{{ __('ui.nav.language') }}">
                    <form method="POST" action="{{ route('language.update') }}">
                        @csrf
                        <input type="hidden" name="locale" value="en">
                        <input type="hidden" name="return_to" value="{{ request()->getRequestUri() }}">
                        <button class="language-option {{ app()->isLocale('en') ? 'is-active' : '' }}" type="submit" lang="en" aria-pressed="{{ app()->isLocale('en') ? 'true' : 'false' }}">{{ __('ui.nav.english') }}</button>
                    </form>
                    <form method="POST" action="{{ route('language.update') }}">
                        @csrf
                        <input type="hidden" name="locale" value="ar">
                        <input type="hidden" name="return_to" value="{{ request()->getRequestUri() }}">
                        <button class="language-option {{ app()->isLocale('ar') ? 'is-active' : '' }}" type="submit" lang="ar" dir="rtl" aria-pressed="{{ app()->isLocale('ar') ? 'true' : 'false' }}">{{ __('ui.nav.arabic') }}</button>
                    </form>
                </div>

                <button class="theme-toggle" type="button" data-theme-toggle aria-label="{{ __('ui.nav.theme') }}" title="{{ __('ui.nav.theme') }}">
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
            <a class="footer-brand" href="{{ route('home') }}">INSIDE THE MACHINE<span> / {{ app()->isLocale('ar') ? 'الدليل 001' : 'FIELD GUIDE 001' }}</span></a>
            <p>{{ __('ui.footer.message') }}</p>
            <a class="footer-top" href="#main-content">{{ __('ui.footer.top') }}</a>
        </div>
    </footer>
</body>
</html>
