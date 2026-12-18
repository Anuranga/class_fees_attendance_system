@extends('layouts.public')

@section('title', __('portal.home_title'))

@section('content')
<div class="max-w-6xl mx-auto py-2 sm:py-8 space-y-10 sm:space-y-20">

    <!-- HERO SECTION -->
    <div class="rounded-2xl sm:rounded-3xl bg-white dark:bg-slate-900 border border-stone-200/90 dark:border-slate-800 p-6 sm:p-10 lg:p-12 shadow-sm dark:shadow-xl relative overflow-hidden transition-colors">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center relative z-10">
            <div class="lg:col-span-7 space-y-5">
                <!-- Subtitle Tag -->
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-lg bg-amber-50 dark:bg-amber-500/10 border border-amber-200/80 dark:border-amber-400/30 text-amber-800 dark:text-amber-300 text-xs font-semibold">
                    <i class="fa-solid fa-sun text-amber-500 text-[11px]"></i>
                    <span>{{ __('portal.hero_badge') }}</span>
                </div>

                <h1 class="text-3xl sm:text-5xl lg:text-[3.4rem] font-extrabold text-slate-900 dark:text-white">
                    {{ __('portal.hero_title_1') }} <span class="text-indigo-700 dark:text-amber-300">{{ __('portal.hero_title_2') }}</span>
                </h1>

                <p class="text-sm sm:text-base text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl">
                    {{ __('portal.hero_desc') }}
                </p>

                <!-- Action CTAs -->
                <div class="pt-2 flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3">
                    <a href="{{ route('public.apply') }}" 
                       class="w-full sm:w-auto justify-center px-6 py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs sm:text-sm shadow-sm flex items-center gap-2.5 transition-colors cursor-pointer">
                        <i class="fa-solid fa-shapes text-base"></i>
                        <span>{{ __('portal.hero_cta_apply') }}</span>
                    </a>

                    <a href="{{ route('login') }}" 
                       class="w-full sm:w-auto justify-center px-5 py-3.5 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white font-semibold text-xs sm:text-sm flex items-center gap-2 transition-colors">
                        <i class="fa-solid fa-chalkboard-user"></i>
                        <span>{{ __('portal.hero_cta_staff') }}</span>
                    </a>

                    <a href="{{ route('public.lookup') }}" 
                       class="w-full sm:w-auto justify-center px-4 py-3.5 rounded-xl bg-stone-50 hover:bg-stone-100 text-slate-700 border border-stone-300 dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 dark:border-slate-700 font-semibold text-xs sm:text-sm flex items-center gap-2 transition-colors">
                        <i class="fa-solid fa-id-card text-indigo-600 dark:text-cyan-400"></i>
                        <span>{{ __('portal.hero_cta_pass') }}</span>
                    </a>
                </div>

                <!-- Trust Points -->
                <div class="pt-4 flex flex-wrap items-center gap-4 sm:gap-6 text-xs text-slate-600 dark:text-slate-400 border-t border-slate-200 dark:border-slate-800/80">
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-shield-heart text-pink-500"></i> {{ __('portal.hero_trust_1') }}</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-qrcode text-emerald-500"></i> {{ __('portal.hero_trust_2') }}</span>
                    <span class="flex items-center gap-1.5"><i class="fa-solid fa-brain text-amber-500"></i> {{ __('portal.hero_trust_3') }}</span>
                </div>
            </div>

            <!-- Hero Graphic Feature Card -->
            <div class="lg:col-span-5">
                <div class="rounded-3xl bg-white/90 dark:bg-slate-900/80 border border-slate-200 dark:border-slate-700/80 p-5 sm:p-6 shadow-md dark:shadow-2xl relative space-y-4 transition-colors">
                    <div class="relative rounded-2xl overflow-hidden aspect-4/3 border border-slate-200 dark:border-slate-700/60 shadow-inner group">
                        <img src="https://images.unsplash.com/photo-1587654780291-39c9404d746b?auto=format&fit=crop&w=800&q=80" 
                             alt="{{ __('portal.hero_card_badge') }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/20 to-transparent"></div>
                        <div class="absolute bottom-3 left-3 right-3 text-white">
                            <span class="px-2.5 py-0.5 rounded-md text-[10px] font-black bg-amber-400 text-slate-950">
                                {{ __('portal.hero_card_badge') }}
                            </span>
                            <p class="text-xs font-bold mt-1.5 text-white">{{ __('portal.hero_card_quote') }}</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-xs">
                        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60">
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold block">{{ __('portal.hero_stat_age_label') }}</span>
                            <span class="text-sm font-black text-amber-600 dark:text-amber-300">{{ __('portal.hero_stat_age_val') }}</span>
                        </div>
                        <div class="p-3 rounded-2xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/60">
                            <span class="text-[11px] text-slate-500 dark:text-slate-400 font-semibold block">{{ __('portal.hero_stat_schools_label') }}</span>
                            <span class="text-sm font-black text-emerald-600 dark:text-emerald-400">{{ __('portal.hero_stat_schools_val', ['count' => $schools->count()]) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION: CHILD DEVELOPMENT STAGES -->
    <div id="development" class="space-y-10 scroll-mt-24">
        <div class="text-center max-w-3xl mx-auto space-y-2">
            <span class="px-3.5 py-1 rounded-full text-xs font-bold bg-pink-50 dark:bg-pink-500/10 text-pink-700 dark:text-pink-300 border border-pink-200 dark:border-pink-500/20">
                {{ __('portal.dev_badge') }}
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">
                {{ __('portal.dev_title') }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
                {{ __('portal.dev_desc') }}
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- STAGE 1 -->
            <div class="rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200/90 dark:border-slate-700/80 p-6 shadow-sm dark:shadow-xl hover:border-pink-400 dark:hover:border-pink-500/40 hover:shadow-md transition-all flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="relative rounded-2xl overflow-hidden aspect-16/9 border border-slate-200 dark:border-slate-700/60 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=700&q=80" 
                             alt="{{ __('portal.s1_title') }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-pink-500 text-white shadow">
                                {{ __('portal.s1_age') }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-bold text-pink-600 dark:text-pink-400 block">{{ __('portal.s1_tag') }}</span>
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white mt-1">{{ __('portal.s1_title') }}</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">{{ __('portal.s1_desc') }}</p>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-slate-100 dark:border-slate-700/60 text-xs text-slate-600 dark:text-slate-300">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-shapes text-pink-500 mt-0.5"></i>
                            <span><strong>{{ __('portal.s1_b1_t') }}</strong> {{ __('portal.s1_b1_d') }}</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-heart text-rose-500 mt-0.5"></i>
                            <span><strong>{{ __('portal.s1_b2_t') }}</strong> {{ __('portal.s1_b2_d') }}</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-person-walking text-amber-500 mt-0.5"></i>
                            <span><strong>{{ __('portal.s1_b3_t') }}</strong> {{ __('portal.s1_b3_d') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-xs text-pink-600 dark:text-pink-300 font-semibold">
                    <span>{{ __('portal.s1_footer') }}</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>

            <!-- STAGE 2 -->
            <div class="rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200/90 dark:border-slate-700/80 p-6 shadow-sm dark:shadow-xl hover:border-amber-400 dark:hover:border-amber-500/40 hover:shadow-md transition-all flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="relative rounded-2xl overflow-hidden aspect-16/9 border border-slate-200 dark:border-slate-700/60 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?auto=format&fit=crop&w=700&q=80" 
                             alt="{{ __('portal.s2_title') }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-500 text-slate-950 shadow">
                                {{ __('portal.s2_age') }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-bold text-amber-600 dark:text-amber-400 block">{{ __('portal.s2_tag') }}</span>
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white mt-1">{{ __('portal.s2_title') }}</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">{{ __('portal.s2_desc') }}</p>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-slate-100 dark:border-slate-700/60 text-xs text-slate-600 dark:text-slate-300">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-comments text-amber-500 mt-0.5"></i>
                            <span><strong>{{ __('portal.s2_b1_t') }}</strong> {{ __('portal.s2_b1_d') }}</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-paintbrush text-pink-500 mt-0.5"></i>
                            <span><strong>{{ __('portal.s2_b2_t') }}</strong> {{ __('portal.s2_b2_d') }}</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-users text-cyan-600 dark:text-cyan-400 mt-0.5"></i>
                            <span><strong>{{ __('portal.s2_b3_t') }}</strong> {{ __('portal.s2_b3_d') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-xs text-amber-600 dark:text-amber-300 font-semibold">
                    <span>{{ __('portal.s2_footer') }}</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>

            <!-- STAGE 3 -->
            <div class="rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200/90 dark:border-slate-700/80 p-6 shadow-sm dark:shadow-xl hover:border-cyan-400 dark:hover:border-cyan-500/40 hover:shadow-md transition-all flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="relative rounded-2xl overflow-hidden aspect-16/9 border border-slate-200 dark:border-slate-700/60 shadow-sm">
                        <img src="{{ asset('images/lkg-phonics-blocks.jpg') }}" 
                             alt="{{ __('portal.s3_title') }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-cyan-500 text-slate-950 shadow">
                                {{ __('portal.s3_age') }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-bold text-cyan-600 dark:text-cyan-400 block">{{ __('portal.s3_tag') }}</span>
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white mt-1">{{ __('portal.s3_title') }}</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">{{ __('portal.s3_desc') }}</p>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-slate-100 dark:border-slate-700/60 text-xs text-slate-600 dark:text-slate-300">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-arrow-down-a-z text-cyan-500 mt-0.5"></i>
                            <span><strong>{{ __('portal.s3_b1_t') }}</strong> {{ __('portal.s3_b1_d') }}</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-arrow-up-1-9 text-emerald-500 mt-0.5"></i>
                            <span><strong>{{ __('portal.s3_b2_t') }}</strong> {{ __('portal.s3_b2_d') }}</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-handshake text-indigo-500 mt-0.5"></i>
                            <span><strong>{{ __('portal.s3_b3_t') }}</strong> {{ __('portal.s3_b3_d') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-xs text-cyan-600 dark:text-cyan-300 font-semibold">
                    <span>{{ __('portal.s3_footer') }}</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>

            <!-- STAGE 4 -->
            <div class="rounded-3xl bg-white dark:bg-slate-800/50 border border-slate-200/90 dark:border-slate-700/80 p-6 shadow-sm dark:shadow-xl hover:border-emerald-400 dark:hover:border-emerald-500/40 hover:shadow-md transition-all flex flex-col justify-between group">
                <div class="space-y-4">
                    <div class="relative rounded-2xl overflow-hidden aspect-16/9 border border-slate-200 dark:border-slate-700/60 shadow-sm">
                        <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=700&q=80" 
                             alt="{{ __('portal.s4_title') }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute top-3 left-3">
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-emerald-500 text-slate-950 shadow">
                                {{ __('portal.s4_age') }}
                            </span>
                        </div>
                    </div>

                    <div>
                        <span class="text-xs font-bold text-emerald-600 dark:text-emerald-400 block">{{ __('portal.s4_tag') }}</span>
                        <h3 class="text-xl font-extrabold text-slate-900 dark:text-white mt-1">{{ __('portal.s4_title') }}</h3>
                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-2 leading-relaxed">{{ __('portal.s4_desc') }}</p>
                    </div>

                    <div class="space-y-2 pt-2 border-t border-slate-100 dark:border-slate-700/60 text-xs text-slate-600 dark:text-slate-300">
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-book-open-reader text-emerald-500 mt-0.5"></i>
                            <span><strong>{{ __('portal.s4_b1_t') }}</strong> {{ __('portal.s4_b1_d') }}</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-calculator text-amber-500 mt-0.5"></i>
                            <span><strong>{{ __('portal.s4_b2_t') }}</strong> {{ __('portal.s4_b2_d') }}</span>
                        </div>
                        <div class="flex items-start gap-2">
                            <i class="fa-solid fa-award text-purple-500 mt-0.5"></i>
                            <span><strong>{{ __('portal.s4_b3_t') }}</strong> {{ __('portal.s4_b3_d') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-xs text-emerald-600 dark:text-emerald-300 font-semibold">
                    <span>{{ __('portal.s4_footer') }}</span>
                    <i class="fa-solid fa-arrow-right"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- SECTION: 6 CORE PILLARS -->
    <div id="programs" class="space-y-10 scroll-mt-24">
        <div class="text-center max-w-3xl mx-auto space-y-2">
            <span class="px-3.5 py-1 rounded-full text-xs font-bold bg-amber-50 dark:bg-amber-400/10 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-400/20">
                {{ __('portal.pillars_badge') }}
            </span>
            <h2 class="text-2xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">
                {{ __('portal.pillars_title') }}
            </h2>
            <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-2xl mx-auto leading-relaxed">
                {{ __('portal.pillars_desc') }}
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach([
                ['icon' => 'fa-gamepad', 'bg' => 'bg-amber-50 dark:bg-amber-400/10 text-amber-600 dark:text-amber-400', 'hover' => 'hover:border-amber-400 dark:hover:border-amber-400/50', 't' => 'p1_t', 'd' => 'p1_d'],
                ['icon' => 'fa-music', 'bg' => 'bg-pink-50 dark:bg-pink-400/10 text-pink-600 dark:text-pink-400', 'hover' => 'hover:border-pink-400 dark:hover:border-pink-400/50', 't' => 'p2_t', 'd' => 'p2_d'],
                ['icon' => 'fa-language', 'bg' => 'bg-cyan-50 dark:bg-cyan-400/10 text-cyan-600 dark:text-cyan-400', 'hover' => 'hover:border-cyan-400 dark:hover:border-cyan-400/50', 't' => 'p3_t', 'd' => 'p3_d'],
                ['icon' => 'fa-person-running', 'bg' => 'bg-emerald-50 dark:bg-emerald-400/10 text-emerald-600 dark:text-emerald-400', 'hover' => 'hover:border-emerald-400 dark:hover:border-emerald-400/50', 't' => 'p4_t', 'd' => 'p4_d'],
                ['icon' => 'fa-heart-pulse', 'bg' => 'bg-purple-50 dark:bg-purple-400/10 text-purple-600 dark:text-purple-400', 'hover' => 'hover:border-purple-400 dark:hover:border-purple-400/50', 't' => 'p5_t', 'd' => 'p5_d'],
                ['icon' => 'fa-qrcode', 'bg' => 'bg-indigo-50 dark:bg-indigo-400/10 text-indigo-600 dark:text-indigo-400', 'hover' => 'hover:border-indigo-400 dark:hover:border-indigo-400/50', 't' => 'p6_t', 'd' => 'p6_d'],
            ] as $pillar)
                <div class="p-6 rounded-3xl bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 shadow-sm dark:shadow-none hover:shadow-md {{ $pillar['hover'] }} transition-all space-y-3">
                    <div class="w-12 h-12 rounded-2xl {{ $pillar['bg'] }} flex items-center justify-center text-xl">
                        <i class="fa-solid {{ $pillar['icon'] }}"></i>
                    </div>
                    <h4 class="text-base font-bold text-slate-900 dark:text-white">{{ __('portal.' . $pillar['t']) }}</h4>
                    <p class="text-xs text-slate-600 dark:text-slate-400 leading-relaxed">{{ __('portal.' . $pillar['d']) }}</p>
                </div>
            @endforeach
        </div>
    </div>

    <!-- SECTION: MEMBER PRE-SCHOOLS SHOWCASE -->
    <div id="preschools" class="space-y-8 scroll-mt-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-cyan-50 dark:bg-cyan-500/10 text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-500/20">
                    {{ __('portal.schools_badge') }}
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white mt-2">
                    {{ __('portal.schools_title') }}
                </h2>
                <p class="text-xs text-slate-600 dark:text-slate-400">{{ __('portal.schools_desc') }}</p>
            </div>

            <a href="{{ route('public.apply') }}" 
               class="px-4 py-2 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 shadow-xs dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 dark:border-slate-700 text-xs font-bold transition-all flex items-center gap-2 self-start sm:self-auto">
                <span>{{ __('portal.schools_view_all') }}</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($schools as $s)
                <div class="rounded-3xl bg-white dark:bg-slate-800/60 border border-slate-200 dark:border-slate-700/80 p-6 flex flex-col justify-between hover:border-indigo-400 dark:hover:border-indigo-500/50 transition-all shadow-sm dark:shadow-lg group">
                    <div>
                        <div class="flex items-start justify-between gap-2 mb-3">
                            <div class="w-12 h-12 rounded-2xl gradient-brand text-white flex items-center justify-center text-xl font-bold shadow-sm">
                                <i class="fa-solid fa-school"></i>
                            </div>
                            @if($s->is_admission_open)
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/30 flex items-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                                    <span>{{ __('portal.schools_open') }}</span>
                                </span>
                            @else
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-semibold text-slate-500 dark:text-slate-400 bg-slate-100 dark:bg-slate-800 border border-slate-200 dark:border-slate-700">
                                    {{ __('portal.schools_soon') }}
                                </span>
                            @endif
                        </div>

                        <h3 class="text-lg font-bold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400 transition-colors">
                            {{ $s->name ?: __('portal.schools_default_name') }}
                        </h3>
                        @if($s->motto)
                            <p class="text-xs italic text-amber-700 dark:text-amber-300 font-medium mt-1 line-clamp-1">"{{ $s->motto }}"</p>
                        @endif

                        <p class="text-xs text-slate-600 dark:text-slate-300 mt-3 line-clamp-3 leading-relaxed">
                            {{ $s->about_us ?: __('portal.schools_default_about') }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 dark:border-slate-700/60 space-y-3">
                        <div class="text-[11px] text-slate-500 dark:text-slate-400 space-y-1">
                            @if($s->contact_phone)
                                <p><i class="fa-solid fa-phone text-slate-400 dark:text-slate-500 w-4"></i> {{ $s->contact_phone }}</p>
                            @endif
                            @if($s->address)
                                <p class="truncate"><i class="fa-solid fa-location-dot text-slate-400 dark:text-slate-500 w-4"></i> {{ $s->address }}</p>
                            @endif
                        </div>

                        <a href="{{ route('public.apply', $s->slug ?: $s->registration_token) }}" 
                           class="w-full py-2.5 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white font-bold text-xs shadow-xs flex items-center justify-center gap-2 transition-colors">
                            <i class="fa-solid fa-file-pen text-xs"></i>
                            <span>{{ __('portal.schools_apply_btn') }}</span>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-10 text-center text-slate-500 dark:text-slate-400 bg-white dark:bg-slate-800/40 rounded-3xl border border-slate-200 dark:border-slate-700">
                    <i class="fa-solid fa-school text-3xl mb-2 text-slate-400 dark:text-slate-500 block"></i>
                    <p>{{ __('portal.schools_empty') }}</p>
                </div>
            @endforelse
        </div>
    </div>

    <!-- CALLOUT BANNER: FOR PRE-SCHOOL PRINCIPALS & STAFF -->
    <div class="rounded-3xl bg-amber-50/70 dark:bg-slate-800/80 border border-amber-200/80 dark:border-slate-700 p-6 sm:p-12 shadow-sm dark:shadow-xl relative overflow-hidden transition-colors">
        <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">
            <div class="md:col-span-8 space-y-3">
                <span class="px-3 py-1 rounded-full text-xs font-bold bg-indigo-100 dark:bg-indigo-400/20 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-400/30">
                    {{ __('portal.principal_badge') }}
                </span>
                <h3 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white">
                    {{ __('portal.principal_title') }}
                </h3>
                <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-300 leading-relaxed max-w-xl">
                    {{ __('portal.principal_desc') }}
                </p>
                <div class="pt-2 flex flex-wrap items-center gap-3">
                    <a href="{{ route('login') }}" 
                       class="px-6 py-3 rounded-xl bg-indigo-700 hover:bg-indigo-800 text-white text-xs sm:text-sm font-bold shadow-xs flex items-center gap-2 transition-colors">
                        <i class="fa-solid fa-right-to-bracket"></i>
                        <span>{{ __('portal.principal_login') }}</span>
                    </a>
                    <a href="{{ route('register') }}" 
                       class="px-5 py-3 rounded-xl bg-white hover:bg-slate-50 text-slate-700 border border-slate-300 shadow-xs dark:bg-slate-800 dark:hover:bg-slate-700 dark:text-slate-200 dark:border-slate-700 text-xs sm:text-sm font-semibold transition-colors flex items-center gap-2">
                        <i class="fa-solid fa-school-flag text-indigo-600 dark:text-indigo-400"></i>
                        <span>{{ __('portal.principal_register') }}</span>
                    </a>
                </div>
            </div>

            <div class="md:col-span-4 flex items-center justify-center">
                <div class="w-36 h-36 rounded-3xl bg-white/90 dark:bg-indigo-500/10 border border-amber-200 dark:border-indigo-500/30 flex flex-col items-center justify-center text-center p-4 shadow-sm dark:shadow-xl">
                    <i class="fa-solid fa-chalkboard-user text-4xl text-indigo-700 dark:text-indigo-400 mb-2"></i>
                    <span class="text-xs font-extrabold text-slate-900 dark:text-white">{{ __('portal.principal_box_t') }}</span>
                    <span class="text-[10px] text-slate-500 dark:text-slate-400 mt-0.5">{{ __('portal.principal_box_s') }}</span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
