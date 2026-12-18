@extends('layouts.public')

@section('title', 'පෙර පාසල තෝරන්න - Online ඇතුළත් කිරීම්')

@section('content')
<div class="max-w-4xl mx-auto py-6 sm:py-10 space-y-8">

    <div class="text-center space-y-2">
        <span class="inline-block px-3.5 py-1 rounded-full text-xs font-bold bg-amber-50 dark:bg-amber-400/10 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-400/20 mb-1">
            පෙර පාසල් Online ඇතුළත් කිරීම්
        </span>
        <h1 class="text-2xl sm:text-4xl font-black text-slate-900 dark:text-white tracking-tight">ඔබගේ පෙර පාසල තෝරන්න</h1>
        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 max-w-xl mx-auto leading-relaxed">
            කරුණාකර ඔබගේ දරුවා ඇතුළත් කිරීමට බලාපොරොත්තු වන පෙර පාසල පහතින් තෝරා Online අයදුම්පත සම්පූර්ණ කරන්න.
        </p>
    </div>

    <!-- Schools Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
        @forelse($schools as $sch)
            <div class="rounded-3xl bg-white dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 p-6 flex flex-col justify-between shadow-lg dark:shadow-xl hover:border-amber-400 dark:hover:border-amber-400/50 transition-all group">
                <div class="space-y-4">
                    <div class="w-16 h-16 rounded-2xl bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 overflow-hidden flex items-center justify-center p-2 text-2xl text-amber-500 dark:text-amber-400">
                        @if($sch->logo_path)
                            <img src="{{ asset('storage/' . $sch->logo_path) }}" class="w-full h-full object-contain">
                        @else
                            <i class="fa-solid fa-shapes"></i>
                        @endif
                    </div>

                    <div>
                        <span class="text-[11px] font-bold text-amber-600 dark:text-amber-300">අධ්‍යයන වර්ෂය {{ $sch->academic_year }}</span>
                        <h2 class="text-lg font-extrabold text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-amber-300 transition-colors mt-0.5">{{ $sch->name }}</h2>
                        <p class="text-xs text-slate-600 dark:text-slate-400 mt-1 line-clamp-2">{{ $sch->motto ?: 'මුල් ළමාවිය රැකවරණය සහ සංවර්ධනය' }}</p>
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
                           class="w-full py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-xs shadow-md shadow-amber-500/20 flex items-center justify-center gap-2 transition-all">
                            <span>අයදුම්පත පුරවන්න</span>
                            <i class="fa-solid fa-arrow-right text-xs"></i>
                        </a>
                    @else
                        <div class="w-full py-2.5 rounded-xl bg-slate-100 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 font-bold text-xs text-center">
                            දැනට ඇතුළත් කිරීම් වසා ඇත
                        </div>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-span-full rounded-2xl bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 p-8 text-center text-slate-500 dark:text-slate-400 text-xs">
                තවමත් පෙර පාසල් ලියාපදිංචි වී නොමැත.
            </div>
        @endforelse
    </div>

</div>
@endsection
