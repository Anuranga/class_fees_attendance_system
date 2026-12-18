@extends('layouts.public')

@section('title', 'දරුවාගේ QR හැඳුනුම්පත සොයන්න')

@section('content')
<div class="max-w-2xl mx-auto py-6 sm:py-8">

    <div class="text-center mb-8">
        <div class="w-12 h-12 rounded-2xl bg-indigo-50 dark:bg-indigo-500/10 border border-indigo-200 dark:border-indigo-500/20 text-indigo-600 dark:text-indigo-400 flex items-center justify-center text-xl mx-auto mb-3 shadow-xs">
            <i class="fa-solid fa-id-card"></i>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">දරුවාගේ QR හැඳුනුම්පත සොයන්න</h1>
        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">දරුවාගේ ඇතුළත් වීමේ අංකය, දුරකථන අංකය හෝ සම්පූර්ණ නම ඇතුළත් කර QR හැඳුනුම්පත ලබා ගන්න</p>
    </div>

    <!-- Search Box -->
    <div class="rounded-2xl bg-white dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 p-5 sm:p-6 shadow-xl dark:shadow-2xl mb-8">
        <form action="{{ route('public.lookup') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" name="query" value="{{ $query }}" required
                       placeholder="ඇතුළත් වීමේ අංකය (උදා: ADM-00001) හෝ දුරකථන අංකය..."
                       class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 text-sm focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/30 transition-all">
            </div>
            <button type="submit" 
                    class="px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white font-bold text-sm shadow-lg shadow-indigo-600/30 flex items-center justify-center gap-2 transition-all cursor-pointer">
                <span>හැඳුනුම්පත සොයන්න</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </form>
    </div>

    <!-- Search Results -->
    @if($query)
        <div>
            <h2 class="text-xs font-bold text-slate-500 dark:text-slate-400 mb-4">
                "{{ $query }}" සඳහා හමු වූ පන්ති ගණන: {{ $enrollments->count() }}
            </h2>

            @if($enrollments->isEmpty())
                <div class="rounded-2xl bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 p-8 text-center shadow-sm">
                    <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 flex items-center justify-center text-xl mx-auto mb-3">
                        <i class="fa-solid fa-user-slash"></i>
                    </div>
                    <p class="text-sm font-semibold text-slate-900 dark:text-white">QR හැඳුනුම්පතක් හමු නොවීය</p>
                    <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">කරුණාකර ඇතුළත් වීමේ අංකය හෝ දුරකථන අංකය නිවැරදිදැයි පරීක්ෂා කරන්න, නැතහොත් පන්ති ගුරුවරිය අමතන්න.</p>
                </div>
            @else
                <div class="space-y-4">
                    @foreach($enrollments as $item)
                        <div class="rounded-2xl bg-white dark:bg-slate-800/70 border border-slate-200 dark:border-slate-700/80 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-indigo-400 dark:hover:border-indigo-500/50 transition-all shadow-md dark:shadow-lg">
                            <div class="flex items-start gap-4">
                                <img src="{{ $item->student->avatar_url }}" alt="{{ $item->student->full_name }}" 
                                     class="w-12 h-12 rounded-xl object-cover border border-indigo-200 dark:border-indigo-400/40 bg-slate-100 dark:bg-slate-900 shadow shrink-0"
                                     onerror="this.onerror=null; this.src='{{ asset('images/avatars/' . ($item->student->gender === 'female' ? 'female.svg' : 'male.svg')) }}';">
                                <div>
                                    <div class="flex flex-wrap items-center gap-2">
                                        <h3 class="text-base font-bold text-slate-900 dark:text-white">{{ $item->student->full_name }}</h3>
                                        <span class="px-2 py-0.5 rounded text-[10px] font-mono bg-indigo-50 dark:bg-indigo-500/20 text-indigo-700 dark:text-indigo-300 border border-indigo-200 dark:border-indigo-500/30">
                                            {{ $item->student->admission_number }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-slate-700 dark:text-slate-300 mt-1 font-medium">{{ $item->classRoom->name }} ({{ $item->classRoom->grade_level }})</p>
                                    <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">ගුරුවරිය: {{ $item->classRoom->teacher->name }} &bull; අංකය: <span class="font-mono text-emerald-600 dark:text-emerald-400">{{ $item->student_class_uid }}</span></p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 sm:self-center">
                                <a href="{{ route('public.pass', $item->qr_token) }}" 
                                   class="w-full sm:w-auto justify-center px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold flex items-center gap-2 shadow transition-all">
                                    <i class="fa-solid fa-id-card"></i>
                                    <span>QR හැඳුනුම්පත බලන්න / Print</span>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

</div>
@endsection
