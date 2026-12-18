@extends('layouts.public')

@section('title', __('portal.select_title'))

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:py-10 space-y-8">

    <div class="text-center space-y-2">
        <span class="inline-block px-3.5 py-1 rounded-full text-xs font-bold bg-amber-50 dark:bg-amber-400/10 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-400/20 mb-1">
            {{ __('portal.select_badge') }}
        </span>
        <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">{{ __('portal.select_heading') }}</h1>
        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-xl mx-auto leading-relaxed">
            {{ __('portal.select_desc') }}
        </p>
    </div>

    <!-- Schools Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @forelse($schools as $sch)
            <div class="rounded-3xl bg-white dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 p-6 flex flex-col justify-between shadow-sm dark:shadow-xl hover:border-amber-400 dark:hover:border-amber-400/50 transition-all group">
                <div class="space-y-4">
                    <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 overflow-hidden flex items-center justify-center p-2 text-2xl text-amber-500 dark:text-amber-400">
                        @if($sch->logo_path)
                            <img src="{{ asset('storage/' . $sch->logo_path) }}" class="w-full h-full object-contain">
                        @else
                            <i class="fa-solid fa-shapes"></i>
                        @endif
                    </div>

                    <div>
                        <span class="text-[11px] font-bold text-amber-600 dark:text-amber-300">{{ __('portal.select_year', ['year' => $sch->academic_year]) }}</span>
                        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white group-hover:text-indigo-700 dark:group-hover:text-amber-300 transition-colors mt-0.5">{{ $sch->name }}</h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 line-clamp-2">{{ $sch->motto ?: __('portal.select_default_motto') }}</p>
                    </div>

                    @if($sch->contact_phone)
                        <p class="text-xs text-slate-600 dark:text-slate-400 flex items-center gap-1.5">
                            <i class="fa-solid fa-phone text-emerald-500 dark:text-emerald-400 text-xs"></i>
                            <span class="font-mono">{{ $sch->contact_phone }}</span>
                        </p>
                    @endif
                </div>

                <div class="pt-5 border-t border-slate-100 dark:border-slate-700/60 mt-4">
                    @if($sch->is_admission_open)
                        <a href="{{ route('public.apply', $sch->slug ?: $sch->registration_token) }}"
                           class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs shadow-xs flex items-center justify-center gap-2 transition-colors">
                            <span>{{ __('portal.select_btn') }}</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    @else
                        <div class="w-full py-2.5 rounded-xl bg-slate-100 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 font-bold text-xs text-center">
                            {{ __('portal.select_closed') }}
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 p-8 text-center text-slate-500 dark:text-slate-400 text-xs">
                {{ __('portal.schools_empty') }}
            </div>
        @endforelse
    </div>

</div>
@endsection
