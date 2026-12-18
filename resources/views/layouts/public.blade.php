<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#4f46e5">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SmartPreSchool') - {{ __('portal.site_suffix') }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <!-- Theme Initialization Script (Prevents flash of wrong theme) -->
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Google Fonts: Abhaya Libre (Sri Lankan Sinhala Display) + Yaldevi (Sinhala UI) + Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Abhaya+Libre:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Yaldevi:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Legacy-browser & Cross-OS Sinhala Typography Compatibility -->
    <style>
        body {
            font-family: 'Plus Jakarta Sans', 'Yaldevi', 'Noto Sans Sinhala', 'Nirmala UI', 'Iskoola Pota', 'Sinhala Sangam MN', sans-serif;
            text-rendering: optimizeLegibility;
            font-feature-settings: "kern" 1, "liga" 1;
        }
        html[lang="si"] body {
            font-family: 'Yaldevi', 'Noto Sans Sinhala', 'Nirmala UI', 'Iskoola Pota', 'Sinhala Sangam MN', 'Plus Jakarta Sans', sans-serif;
            line-height: 1.65;
            letter-spacing: 0 !important;
        }
        html[lang="si"] h1,
        html[lang="si"] h2,
        html[lang="si"] h3,
        html[lang="si"] .font-display {
            font-family: 'Abhaya Libre', 'Iskoola Pota', 'Nirmala UI', 'Sinhala Sangam MN', 'Noto Sans Sinhala', serif;
            letter-spacing: 0 !important;
            line-height: 1.28;
        }
    </style>
    @stack('styles')
</head>
<body class="h-full antialiased bg-[#faf9f6] text-slate-800 dark:bg-slate-900 dark:text-slate-100 flex flex-col justify-between selection:bg-indigo-500 selection:text-white transition-colors duration-200 overflow-x-hidden" x-data="{ mobileNavOpen: false }">

    <!-- Top Responsive Public Bar -->
    <header class="no-print py-3 sm:py-4 px-3.5 sm:px-6 border-b border-slate-200/80 dark:border-slate-800/80 bg-white/95 dark:bg-slate-950/80 backdrop-blur-md sticky top-0 z-30 transition-colors">
        <div class="max-w-6xl mx-auto flex items-center justify-between gap-2 sm:gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                <div class="w-9 h-9 rounded-xl gradient-brand flex items-center justify-center text-white shadow-md shadow-indigo-500/20 shrink-0">
                    <i class="fa-solid fa-shapes"></i>
                </div>
                <div class="min-w-0">
                    @if(isset($school) && request()->routeIs('public.apply*') && !empty($school->name))
                        <span class="font-bold text-sm sm:text-lg text-slate-900 dark:text-white tracking-tight block truncate">{{ $school->name }}</span>
                    @else
                        <span class="font-extrabold text-sm sm:text-lg text-slate-900 dark:text-white tracking-tight block truncate">SmartPreSchool <span class="text-indigo-600 dark:text-indigo-400 font-semibold text-xs sm:text-sm">Hub</span></span>
                    @endif
                </div>
            </a>

            <!-- Desktop Navigation Links -->
            <div class="hidden md:flex items-center gap-4 text-sm font-medium">
                <a href="{{ route('home') }}#development" class="text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-child-reaching text-xs text-pink-500"></i>
                    <span>{{ __('portal.nav_development') }}</span>
                </a>
                <a href="{{ route('home') }}#programs" class="text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-shapes text-xs text-amber-500"></i>
                    <span>{{ __('portal.nav_programs') }}</span>
                </a>
                <a href="{{ route('home') }}#preschools" class="text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-school text-xs text-cyan-500"></i>
                    <span>{{ __('portal.nav_preschools') }}</span>
                </a>
                <a href="{{ route('public.apply.status') }}" class="text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-magnifying-glass text-xs text-emerald-500"></i>
                    <span>{{ __('portal.nav_app_status') }}</span>
                </a>
                <a href="{{ route('public.lookup') }}" class="text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-id-card text-xs text-indigo-500"></i>
                    <span>{{ __('portal.nav_qr_pass') }}</span>
                </a>
            </div>

            <!-- Right Controls (Language Switcher + Theme + Staff Portal + Mobile Menu Toggle) -->
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                <!-- Language Switcher (සිං | EN) -->
                <div class="inline-flex items-center rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 p-0.5 text-[11px] font-bold shrink-0" role="group" aria-label="Language Switcher">
                    <a href="{{ route('lang.switch', 'si') }}"
                       class="px-2 py-1 rounded-lg transition-colors {{ app()->getLocale() === 'si' ? 'bg-white dark:bg-indigo-600 text-indigo-700 dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                        සිං
                    </a>
                    <a href="{{ route('lang.switch', 'en') }}"
                       class="px-2 py-1 rounded-lg transition-colors {{ app()->getLocale() === 'en' ? 'bg-white dark:bg-indigo-600 text-indigo-700 dark:text-white shadow-xs' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white' }}">
                        EN
                    </a>
                </div>

                <!-- Theme Switcher Toggle (Light / Dark) -->
                <button type="button" 
                        onclick="toggleTheme()" 
                        class="w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition-all shadow-xs cursor-pointer shrink-0"
                        title="{{ __('portal.nav_toggle_theme') }}"
                        aria-label="Toggle Theme">
                    <i class="fa-solid fa-sun hidden dark:block text-amber-400 text-sm"></i>
                    <i class="fa-solid fa-moon block dark:hidden text-indigo-600 text-sm"></i>
                </button>

                <a href="{{ route('login') }}" class="px-3 sm:px-3.5 py-2 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white text-xs font-bold shadow-xs flex items-center gap-1.5 transition-colors shrink-0">
                    <i class="fa-solid fa-chalkboard-user text-xs"></i>
                    <span>{{ __('portal.nav_staff_short') }}</span>
                    <span class="hidden sm:inline">{{ __('portal.nav_staff_suffix') }}</span>
                </a>

                <!-- Mobile Hamburger Toggle -->
                <button type="button"
                        @click="mobileNavOpen = !mobileNavOpen"
                        class="md:hidden w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-700 flex items-center justify-center transition-colors cursor-pointer shrink-0"
                        aria-label="Toggle Menu">
                    <i class="fa-solid text-base" :class="mobileNavOpen ? 'fa-xmark' : 'fa-bars'"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Slide-Down Navigation Drawer -->
        <div x-show="mobileNavOpen"
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             @click.outside="mobileNavOpen = false"
             class="md:hidden mt-3 pt-3 border-t border-slate-200 dark:border-slate-800 space-y-1.5"
             style="display: none;">
            <a href="{{ route('public.apply') }}" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl bg-amber-50 dark:bg-amber-500/15 text-amber-800 dark:text-amber-300 font-bold text-sm border border-amber-200 dark:border-amber-500/20">
                <i class="fa-solid fa-shapes w-5 text-center text-amber-500"></i>
                <span>{{ __('portal.mobile_apply') }}</span>
            </a>
            <a href="{{ route('public.apply.status') }}" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 font-semibold text-sm">
                <i class="fa-solid fa-magnifying-glass w-5 text-center text-emerald-500"></i>
                <span>{{ __('portal.mobile_status') }}</span>
            </a>
            <a href="{{ route('public.lookup') }}" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 font-semibold text-sm">
                <i class="fa-solid fa-id-card w-5 text-center text-indigo-500"></i>
                <span>{{ __('portal.mobile_lookup') }}</span>
            </a>
            <a href="{{ route('home') }}#development" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 font-medium text-sm">
                <i class="fa-solid fa-child-reaching w-5 text-center text-pink-500"></i>
                <span>{{ __('portal.mobile_development') }}</span>
            </a>
            <a href="{{ route('home') }}#programs" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 font-medium text-sm">
                <i class="fa-solid fa-puzzle-piece w-5 text-center text-amber-500"></i>
                <span>{{ __('portal.mobile_programs') }}</span>
            </a>
            <a href="{{ route('home') }}#preschools" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 font-medium text-sm">
                <i class="fa-solid fa-school w-5 text-center text-cyan-500"></i>
                <span>{{ __('portal.mobile_preschools') }}</span>
            </a>
            <a href="{{ route('register') }}" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-indigo-700 dark:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 font-bold text-sm border-t border-slate-100 dark:border-slate-800 mt-1 pt-3">
                <i class="fa-solid fa-school-flag w-5 text-center text-indigo-500"></i>
                <span>{{ __('portal.mobile_register') }}</span>
            </a>
        </div>
    </header>

    <!-- Main Public Page -->
    <main class="flex-1 py-5 sm:py-8 px-3.5 sm:px-6">
        @yield('content')
    </main>

    <!-- Public Footer -->
    <footer class="no-print py-6 text-center text-xs text-slate-500 dark:text-slate-400 border-t border-slate-200 dark:border-slate-800/60 bg-white/60 dark:bg-slate-950/40 transition-colors">
        <div class="max-w-6xl mx-auto px-4 flex flex-col sm:flex-row items-center justify-between gap-3">
            <span>&copy; {{ date('Y') }} {{ __('portal.footer_copy') }}</span>
            <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2">
                <a href="{{ route('home') }}" class="hover:text-slate-900 dark:hover:text-slate-300 transition-colors">{{ __('portal.footer_home') }}</a>
                <a href="{{ route('public.apply') }}" class="hover:text-slate-900 dark:hover:text-slate-300 transition-colors">{{ __('portal.footer_select') }}</a>
                <a href="{{ route('public.lookup') }}" class="hover:text-slate-900 dark:hover:text-slate-300 transition-colors">{{ __('portal.footer_lookup') }}</a>
                <a href="{{ route('login') }}" class="hover:text-slate-900 dark:hover:text-slate-300 transition-colors font-semibold text-indigo-600 dark:text-indigo-400">{{ __('portal.footer_login') }}</a>
                <a href="{{ route('register') }}" class="hover:text-slate-900 dark:hover:text-slate-300 transition-colors">{{ __('portal.footer_register') }}</a>
            </div>
        </div>
    </footer>

    <script>
        function toggleTheme() {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        }
    </script>
    @stack('scripts')
</body>
</html>
