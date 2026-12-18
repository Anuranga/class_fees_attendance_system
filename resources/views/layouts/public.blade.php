<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#4f46e5">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'SmartPreSchool') - පෙර පාසල් පද්ධතිය</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('favicon.svg') }}">
    <link rel="apple-touch-icon" href="{{ asset('favicon.svg') }}">

    <!-- Theme Initialization Script (Prevents flash of wrong theme) -->
    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            // Default to cheerful, friendly Light Theme for pre-school
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Google Fonts: Plus Jakarta Sans & Noto Sans Sinhala -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Sinhala:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 Icons CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body { font-family: 'Noto Sans Sinhala', 'Plus Jakarta Sans', sans-serif; }
    </style>
    @stack('styles')
</head>
<body class="h-full antialiased bg-slate-50 text-slate-800 dark:bg-slate-900 dark:text-slate-100 flex flex-col justify-between selection:bg-indigo-500 selection:text-white transition-colors duration-200 overflow-x-hidden" x-data="{ mobileNavOpen: false }">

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
                    <span>ළමා සංවර්ධනය</span>
                </a>
                <a href="{{ route('home') }}#programs" class="text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-shapes text-xs text-amber-500"></i>
                    <span>වැඩසටහන්</span>
                </a>
                <a href="{{ route('home') }}#preschools" class="text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-school text-xs text-cyan-500"></i>
                    <span>පෙර පාසල්</span>
                </a>
                <a href="{{ route('public.apply.status') }}" class="text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-magnifying-glass text-xs text-emerald-500"></i>
                    <span>අයදුම්පත් තත්ත්වය</span>
                </a>
                <a href="{{ route('public.lookup') }}" class="text-slate-600 hover:text-slate-900 dark:text-slate-300 dark:hover:text-white transition-colors flex items-center gap-1.5">
                    <i class="fa-solid fa-id-card text-xs text-indigo-500"></i>
                    <span>QR හැඳුනුම්පත</span>
                </a>
            </div>

            <!-- Right Controls (Theme + Staff Portal + Mobile Menu Toggle) -->
            <div class="flex items-center gap-2 shrink-0">
                <!-- Theme Switcher Toggle (Light / Dark) -->
                <button type="button" 
                        onclick="toggleTheme()" 
                        class="w-9 h-9 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-amber-400 hover:bg-slate-200 dark:hover:bg-slate-700 flex items-center justify-center transition-all shadow-xs cursor-pointer shrink-0"
                        title="ආලෝක / අඳුරු තේමාව මාරු කරන්න"
                        aria-label="Toggle Theme">
                    <i class="fa-solid fa-sun hidden dark:block text-amber-400 text-sm"></i>
                    <i class="fa-solid fa-moon block dark:hidden text-indigo-600 text-sm"></i>
                </button>

                <a href="{{ route('login') }}" class="px-3 sm:px-3.5 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-500 hover:to-purple-500 text-white text-xs font-bold shadow-md shadow-indigo-600/30 flex items-center gap-1.5 transition-all shrink-0">
                    <i class="fa-solid fa-chalkboard-user text-xs"></i>
                    <span>ගුරු</span>
                    <span class="hidden sm:inline">පිවිසුම</span>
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
                <span>පෙර පාසලකට අයදුම් කරන්න</span>
            </a>
            <a href="{{ route('public.apply.status') }}" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 font-semibold text-sm">
                <i class="fa-solid fa-magnifying-glass w-5 text-center text-emerald-500"></i>
                <span>අයදුම්පතේ තත්ත්වය බලන්න</span>
            </a>
            <a href="{{ route('public.lookup') }}" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 font-semibold text-sm">
                <i class="fa-solid fa-id-card w-5 text-center text-indigo-500"></i>
                <span>දරුවාගේ QR හැඳුනුම්පත සොයන්න</span>
            </a>
            <a href="{{ route('home') }}#development" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 font-medium text-sm">
                <i class="fa-solid fa-child-reaching w-5 text-center text-pink-500"></i>
                <span>ළමා සංවර්ධන අදියර</span>
            </a>
            <a href="{{ route('home') }}#programs" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 font-medium text-sm">
                <i class="fa-solid fa-puzzle-piece w-5 text-center text-amber-500"></i>
                <span>ඉගෙනුම් වැඩසටහන්</span>
            </a>
            <a href="{{ route('home') }}#preschools" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 font-medium text-sm">
                <i class="fa-solid fa-school w-5 text-center text-cyan-500"></i>
                <span>සම්බන්ධිත පෙර පාසල්</span>
            </a>
            <a href="{{ route('register') }}" @click="mobileNavOpen = false"
               class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-indigo-700 dark:text-indigo-300 hover:bg-indigo-50 dark:hover:bg-indigo-500/10 font-bold text-sm border-t border-slate-100 dark:border-slate-800 mt-1 pt-3">
                <i class="fa-solid fa-school-flag w-5 text-center text-indigo-500"></i>
                <span>ඔබගේ පෙර පාසල ලියාපදිංචි කරන්න (විදුහල්පති)</span>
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
            <span>&copy; {{ date('Y') }} SmartPreSchool ශ්‍රී ලංකා පෙර පාසල් කළමනාකරණ පද්ධතිය. සියලුම හිමිකම් ඇවිරිණි.</span>
            <div class="flex flex-wrap items-center justify-center gap-x-4 gap-y-2">
                <a href="{{ route('home') }}" class="hover:text-slate-900 dark:hover:text-slate-300 transition-colors">මුල් පිටුව</a>
                <a href="{{ route('public.apply') }}" class="hover:text-slate-900 dark:hover:text-slate-300 transition-colors">පෙර පාසල තෝරන්න</a>
                <a href="{{ route('public.lookup') }}" class="hover:text-slate-900 dark:hover:text-slate-300 transition-colors">QR හැඳුනුම්පත</a>
                <a href="{{ route('login') }}" class="hover:text-slate-900 dark:hover:text-slate-300 transition-colors font-semibold text-indigo-600 dark:text-indigo-400">ගුරු පිවිසුම</a>
                <a href="{{ route('register') }}" class="hover:text-slate-900 dark:hover:text-slate-300 transition-colors">විදුහල්පති ලියාපදිංචිය</a>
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
