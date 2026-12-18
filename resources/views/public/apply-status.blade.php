@extends('layouts.public')

@section('title', 'අයදුම්පතේ තත්ත්වය පරීක්ෂා කරන්න')

@section('content')
<div class="max-w-2xl mx-auto py-6 sm:py-8">

    <div class="text-center mb-8">
        <div class="w-12 h-12 rounded-2xl bg-amber-50 dark:bg-amber-400/10 border border-amber-200 dark:border-amber-400/20 text-amber-600 dark:text-amber-400 flex items-center justify-center text-xl mx-auto mb-3 shadow-xs">
            <i class="fa-solid fa-magnifying-glass"></i>
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">අයදුම්පතේ තත්ත්වය බලන්න</h1>
        <p class="text-xs sm:text-sm text-slate-600 dark:text-slate-400 mt-1">ඔබගේ අයදුම්පත් අංකය (උදා: APP-2026-0001) හෝ WhatsApp දුරකථන අංකය ඇතුළත් කර පරීක්ෂා කරන්න</p>
    </div>

    <!-- Search Box -->
    <div class="rounded-3xl bg-white dark:bg-slate-800/80 border border-slate-200 dark:border-slate-700/80 p-5 sm:p-6 shadow-xl dark:shadow-2xl mb-8">
        <form action="{{ route('public.apply.status') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
            <div class="relative flex-1">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fa-solid fa-magnifying-glass"></i>
                </div>
                <input type="text" name="query" value="{{ $query }}" required
                       placeholder="APP-2026-XXXX හෝ WhatsApp අංකය ඇතුළත් කරන්න..."
                       class="w-full pl-10 pr-4 py-3 rounded-xl bg-slate-50 dark:bg-slate-900 border border-slate-300 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-400/20 transition-all">
            </div>
            <button type="submit" 
                    class="px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 font-black text-sm shadow-lg shadow-amber-500/20 flex items-center justify-center gap-2 transition-all cursor-pointer">
                <span>පරීක්ෂා කරන්න</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </button>
        </form>
    </div>

    @if($query && !$application)
        <div class="rounded-2xl bg-white dark:bg-slate-800/40 border border-slate-200 dark:border-slate-700/60 p-8 text-center shadow-sm">
            <div class="w-12 h-12 rounded-full bg-slate-100 dark:bg-slate-700/50 text-slate-500 dark:text-slate-400 flex items-center justify-center text-xl mx-auto mb-3">
                <i class="fa-solid fa-file-circle-xmark"></i>
            </div>
            <p class="text-sm font-semibold text-slate-900 dark:text-white">අයදුම්පතක් හමු නොවීය</p>
            <p class="text-xs text-slate-600 dark:text-slate-400 mt-1">කරුණාකර ඔබ ඇතුළත් කළ අයදුම්පත් අංකය හෝ WhatsApp අංකය නිවැරදිදැයි පරීක්ෂා කරන්න, නැතහොත් නව අයදුම්පතක් යොමු කරන්න.</p>
            <a href="{{ route('public.apply') }}" class="inline-block mt-4 text-xs font-bold text-indigo-600 dark:text-amber-400 hover:underline">නව අයදුම්පතක් යොමු කරන්න &rarr;</a>
        </div>
    @elseif($application)
        <div class="rounded-3xl bg-white dark:bg-slate-800/90 border border-slate-200 dark:border-slate-700/90 p-6 shadow-xl dark:shadow-2xl space-y-5">
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-200 dark:border-slate-700/60">
                <div>
                    <span class="text-[11px] font-bold text-slate-500 dark:text-slate-400">අයදුම්පත් අංකය</span>
                    <h3 class="text-xl font-black font-mono text-indigo-600 dark:text-amber-400">{{ $application->application_number }}</h3>
                </div>

                @if($application->status === 'enrolled' || $application->status === 'approved')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-500/30">
                        <span class="w-2 h-2 rounded-full bg-emerald-500 dark:bg-emerald-400"></span>
                        තෝරාගෙන ඇත / ඇතුළත් කර ඇත
                    </span>
                @elseif($application->status === 'interview_scheduled')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-cyan-50 dark:bg-cyan-500/20 text-cyan-700 dark:text-cyan-300 border border-cyan-200 dark:border-cyan-500/30">
                        <span class="w-2 h-2 rounded-full bg-cyan-500 dark:bg-cyan-400"></span>
                        සම්මුඛ පරීක්ෂණය සූදානම් කර ඇත
                    </span>
                @elseif($application->status === 'rejected')
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 dark:bg-rose-500/20 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-500/30">
                        <span class="w-2 h-2 rounded-full bg-rose-500 dark:bg-rose-400"></span>
                        තෝරාගෙන නොමැත
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 dark:bg-amber-500/20 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-500/30">
                        <span class="w-2 h-2 rounded-full bg-amber-500 dark:bg-amber-400 animate-pulse"></span>
                        විදුහල්පති පරීක්ෂාව යටතේ පවතී
                    </span>
                @endif
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div>
                    <span class="text-slate-500 dark:text-slate-400 block text-[11px]">දරුවාගේ සම්පූර්ණ නම</span>
                    <span class="font-bold text-slate-900 dark:text-white text-sm">{{ $application->child_full_name }}</span>
                </div>
                <div>
                    <span class="text-slate-500 dark:text-slate-400 block text-[11px]">අයදුම් කළ අංශය</span>
                    <span class="font-bold text-indigo-600 dark:text-cyan-300">{{ $application->target_grade_level }}</span>
                </div>
                <div>
                    <span class="text-slate-500 dark:text-slate-400 block text-[11px]">යොමු කළ දිනය</span>
                    <span class="text-slate-700 dark:text-slate-300">{{ $application->created_at->format('M d, Y - h:i A') }}</span>
                </div>
                <div>
                    <span class="text-slate-500 dark:text-slate-400 block text-[11px]">WhatsApp අංකය</span>
                    <span class="font-mono text-emerald-600 dark:text-emerald-400 font-bold">{{ $application->whatsapp_number }}</span>
                </div>
            </div>

            @if($application->status === 'enrolled' || $application->status === 'approved')
                @php
                    $firstEnrollment = $application->student?->enrollments?->first();
                    $itemsToBring = $application->school?->items_to_bring_sinhala ?: \App\Models\SchoolSetting::defaultSinhalaItems();
                @endphp
                <div class="p-4 rounded-2xl bg-emerald-50 dark:bg-emerald-950/40 border border-emerald-200 dark:border-emerald-500/30 space-y-3">
                    <div class="flex items-center gap-2 text-emerald-700 dark:text-emerald-300 font-bold text-xs">
                        <i class="fa-solid fa-circle-check text-sm"></i>
                        <span>සුභ පැතුම්! ඔබගේ දරුවා පෙර පාසලට සාර්ථකව තෝරාගෙන ඇත.</span>
                    </div>

                    @if($application->student)
                        <div class="text-xs text-slate-700 dark:text-slate-300">
                            ඇතුළත් වීමේ අංකය: <strong class="text-slate-900 dark:text-white font-mono">{{ $application->student->admission_number }}</strong>
                            @if($application->assignedClass)
                                &bull; පන්තිය / කාණ්ඩය: <strong class="text-indigo-700 dark:text-cyan-300">{{ $application->assignedClass->name }}</strong>
                            @endif
                        </div>
                    @endif

                    @if($itemsToBring)
                        <div class="pt-2 border-t border-emerald-200 dark:border-emerald-500/20 text-xs">
                            <span class="font-bold text-emerald-800 dark:text-emerald-300 block mb-1.5 flex items-center gap-1.5">
                                <i class="fa-solid fa-list-check"></i>
                                <span>පළමු දිනයේ රැගෙන ආ යුතු අත්‍යවශ්‍ය ද්‍රව්‍ය ලේඛනය:</span>
                            </span>
                            <pre class="font-sans text-[11px] text-slate-700 dark:text-slate-300 bg-white dark:bg-slate-900/60 p-3 rounded-xl border border-emerald-200 dark:border-emerald-500/20 whitespace-pre-line leading-relaxed">{{ $itemsToBring }}</pre>
                        </div>
                    @endif

                    @if($firstEnrollment)
                        <div class="pt-1">
                            <a href="{{ route('public.pass', $firstEnrollment->qr_token) }}" target="_blank"
                               class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-md transition-all">
                                <i class="fa-solid fa-id-card"></i>
                                <span>දරුවාගේ QR හැඳුනුම්පත බලන්න</span>
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </div>
    @endif

</div>
@endsection
