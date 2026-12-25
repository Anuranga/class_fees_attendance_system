@extends('layouts.app')

@section('title', $classRoom->name)
@section('page-title', $classRoom->name)
@section('page-subtitle', $classRoom->grade_level . ' • Fee: LKR ' . number_format($classRoom->monthly_fee, 2) . ' / month')

@section('content')
<div class="space-y-6" 
     x-data="classDetailsManager()"
     @load-student-calendar.window="openStudentCalendar($event.detail.studentId, '', $event.detail.month)">

    <!-- Class Header & Statistics Bar -->
    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <div class="flex items-center gap-2 mb-2">
                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                    {{ $classRoom->grade_level }}
                </span>

                @if($classRoom->institute_name)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-bold bg-slate-100 text-slate-700 border border-slate-200">
                        <i class="fa-solid fa-building-columns text-indigo-500 text-[10px]"></i>
                        <span>{{ $classRoom->institute_name }}</span>
                    </span>
                @endif

                @if($classRoom->is_registration_open)
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                        Self-Registration Open
                    </span>
                @else
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                        Self-Registration Paused
                    </span>
                @endif
            </div>

            <h1 class="text-2xl font-black text-slate-900">{{ $classRoom->name }}</h1>

            <div class="mt-3 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs text-slate-500">
                <span>Fee: <strong class="text-slate-800">LKR {{ number_format($classRoom->monthly_fee, 2) }}</strong></span>
                <span>Billing Month: <strong class="text-indigo-600 font-mono">{{ $currentMonth }}</strong></span>
                <span>Active Enrollments: <strong class="text-slate-800">{{ $totalEnrolled }}</strong></span>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('teacher.attendance.show', $classRoom) }}" 
               class="px-4 py-2.5 rounded-xl bg-purple-600 hover:bg-purple-500 text-white text-xs font-bold shadow-md shadow-purple-600/30 flex items-center gap-2 transition-all">
                <i class="fa-solid fa-qrcode text-sm"></i>
                <span>Open QR Scanner</span>
            </a>

            <a href="{{ route('teacher.papers.index', ['class_id' => $classRoom->id]) }}" 
               class="px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-400 text-slate-950 text-xs font-bold shadow-md shadow-amber-500/20 flex items-center gap-2 transition-all">
                <i class="fa-solid fa-chart-column text-sm"></i>
                <span>Paper Marks & Graphs</span>
            </a>

            <button type="button" @click="openClassWhatsapp()"
                    class="px-4 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30 flex items-center gap-2 transition-all cursor-pointer">
                <i class="fa-brands fa-whatsapp text-sm"></i>
                <span>Class WhatsApp</span>
            </button>

            <button @click="addStudentModal = true" 
                    class="px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-md shadow-indigo-600/30 flex items-center gap-2 transition-all">
                <i class="fa-solid fa-user-plus"></i>
                <span>Add Student Manually</span>
            </button>

            <button @click="editClassModal = true" 
                    class="px-3 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold border border-slate-200 transition-all cursor-pointer" title="Edit Class Details">
                <i class="fa-solid fa-gear"></i>
            </button>

            @if(!Auth::user()->isAssistant())
                <form action="{{ route('teacher.classes.destroy', $classRoom) }}" method="POST"
                      data-confirm-title="Delete Class?"
                      data-confirm-message="Deleting this class will permanently remove all its enrollments, attendance logs, fee receipts, and paper marks."
                      data-confirm-item="{{ $classRoom->name }} ({{ $classRoom->grade_level }})"
                      data-confirm-button="Delete Class">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-3 py-2.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold border border-rose-200 transition-all cursor-pointer"
                            title="Delete Class">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- Self Registration Link Banner -->
    <div class="rounded-2xl bg-indigo-950 border border-indigo-500/30 p-5 text-white shadow-lg flex flex-col sm:flex-row sm:items-center justify-between gap-4"
         x-data="{ copied: false }">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-500/20 border border-indigo-500/30 text-indigo-400 flex items-center justify-center text-lg shrink-0">
                <i class="fa-solid fa-link"></i>
            </div>
            <div>
                <p class="text-xs font-bold text-white uppercase tracking-wider">Shareable Student Self-Registration URL</p>
                <p class="text-[11px] text-slate-300">Students register via this link to automatically generate their QR ID pass</p>
            </div>
        </div>

        <div class="flex items-center gap-2 max-w-md w-full sm:w-auto">
            <div class="flex-1 bg-slate-900/90 rounded-xl px-3 py-2 border border-slate-700 text-xs font-mono text-slate-300 truncate select-all">
                {{ $classRoom->join_url }}
            </div>
            <button @click="navigator.clipboard.writeText('{{ $classRoom->join_url }}'); copied = true; setTimeout(() => copied = false, 2500)"
                    class="px-3.5 py-2 rounded-xl text-xs font-bold text-white transition-all shrink-0 flex items-center gap-1.5"
                    :class="copied ? 'bg-emerald-600' : 'bg-indigo-600 hover:bg-indigo-500'">
                <i :class="copied ? 'fa-solid fa-check' : 'fa-solid fa-copy'"></i>
                <span x-text="copied ? 'Copied Link!' : 'Copy Link'"></span>
            </button>
            <form action="{{ route('teacher.classes.toggle-registration', $classRoom) }}" method="POST" class="shrink-0">
                @csrf
                <button type="submit" 
                        class="px-3 py-2 rounded-xl text-xs font-semibold border transition-all"
                        :class="'{{ $classRoom->is_registration_open }}' ? 'bg-slate-800 hover:bg-slate-700 border-slate-700 text-slate-300' : 'bg-emerald-600 hover:bg-emerald-500 border-emerald-500 text-white'"
                        title="{{ $classRoom->is_registration_open ? 'Pause registration link' : 'Open registration link' }}">
                    <i class="fa-solid {{ $classRoom->is_registration_open ? 'fa-pause' : 'fa-play' }}"></i>
                </button>
            </form>
        </div>
    </div>

    <!-- Monthly Payment Status Strip -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-white p-4 border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Enrolled</p>
                <p class="text-2xl font-black text-slate-900 mt-0.5">{{ $totalEnrolled }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center font-bold">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-4 border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Paid for {{ $currentMonth }}</p>
                <p class="text-2xl font-black text-emerald-700 mt-0.5">{{ $paidCount }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <div class="rounded-2xl bg-white p-4 border border-slate-200/80 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Pending Fees</p>
                <p class="text-2xl font-black text-amber-700 mt-0.5">{{ $pendingCount }}</p>
            </div>
            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center font-bold">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>
    </div>

    <!-- Enrolled Students Table -->
    <div class="rounded-2xl bg-white border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h2 class="text-base font-bold text-slate-900">Enrolled Students ({{ $enrollments->count() }})</h2>
                <p class="text-xs text-slate-500">View student class UIDs, printable ID passes, and billing cycle status</p>
            </div>

            <div class="flex items-center gap-2">
                <span class="text-xs text-slate-500">Cycle: <strong class="text-slate-800 font-mono">{{ $currentMonth }}</strong></span>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4">Student Details</th>
                        <th class="py-3 px-4">Class UID</th>
                        <th class="py-3 px-4">Joined Via</th>
                        <th class="py-3 px-4">{{ $currentMonth }} Fee Status</th>
                        <th class="py-3 px-4">Guardian Contact</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($enrollments as $enrollment)
                        @php
                            $isPaid = in_array($enrollment->student_id, $paidStudentIds);
                            $attendedDays = (int) ($attendedDaysByStudent->get($enrollment->student_id, 0));
                            $isDue = ! $enrollment->isFreeCard() && ! $isPaid && $attendedDays >= \App\Models\ClassStudent::MIN_ATTENDANCE_DAYS_FOR_FEE;
                        @endphp
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <!-- Student Details (Clickable to view Attendance Calendar) -->
                            <td class="py-3.5 px-4 cursor-pointer group"
                                @click="openStudentCalendar({{ $enrollment->student_id }}, '{{ addslashes($enrollment->student->full_name) }}')"
                                title="Click to view {{ $enrollment->student->full_name }}'s Attendance Calendar">
                                <div class="flex items-center gap-3">
                                    <div class="relative shrink-0">
                                        <img src="{{ $enrollment->student->avatar_url }}" alt="{{ $enrollment->student->full_name }}" 
                                             class="w-10 h-10 rounded-full object-cover border border-slate-200 shadow-xs group-hover:ring-2 group-hover:ring-indigo-500 group-hover:scale-105 transition-all bg-slate-100"
                                             onerror="this.onerror=null; this.src='{{ asset('images/avatars/' . ($enrollment->student->gender === 'female' ? 'female.svg' : 'male.svg')) }}';">
                                        <span class="absolute -bottom-0.5 -right-0.5 w-4 h-4 rounded-full flex items-center justify-center text-[8px] bg-emerald-600 text-white shadow-xs">
                                            <i class="fa-regular fa-calendar-days"></i>
                                        </span>
                                    </div>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <p class="font-bold text-slate-900 text-sm group-hover:text-indigo-600 transition-colors">{{ $enrollment->student->full_name }}</p>
                                            @if($enrollment->isFreeCard())
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">Free Card</span>
                                            @elseif($enrollment->isHalfCard())
                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold bg-amber-50 text-amber-800 border border-amber-200">Half Card (50%)</span>
                                            @endif
                                            <i class="fa-regular fa-calendar text-[11px] text-slate-400 group-hover:text-indigo-600 transition-colors"></i>
                                        </div>
                                        <p class="text-slate-500 text-[11px] font-mono">{{ $enrollment->student->admission_number }} &bull; {{ $enrollment->student->contact_number }}</p>
                                    </div>
                                </div>
                            </td>

                            <!-- UID -->
                            <td class="py-3.5 px-4 font-mono font-semibold text-indigo-700">
                                {{ $enrollment->student_class_uid }}
                            </td>

                            <!-- Joined Via -->
                            <td class="py-3.5 px-4">
                                @if($enrollment->joined_via === 'link')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        <i class="fa-solid fa-link text-[9px]"></i> Link
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-700 border border-slate-200">
                                        <i class="fa-solid fa-hand text-[9px]"></i> Manual
                                    </span>
                                @endif
                            </td>

                            <!-- Fee Status Indicator (Free Card / Paid / Due / Not Yet Due) -->
                            <td class="py-3.5 px-4">
                                @if($enrollment->isFreeCard())
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-gift text-emerald-600"></i>
                                        <span>Free Card</span>
                                    </span>
                                @elseif($isPaid)
                                    @php
                                        $currentMonthPayment = $paidPaymentsByStudent->get($enrollment->student_id);
                                    @endphp
                                    <div class="inline-flex items-center gap-1.5">
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                            <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                            <span>Paid</span>
                                        </span>
                                        @if($currentMonthPayment)
                                            <form action="{{ route('teacher.fees.destroy', $currentMonthPayment) }}" method="POST"
                                                  data-confirm-title="Revert Monthly Payment?"
                                                  data-confirm-message="This will revert the {{ $currentMonth }} payment mark and remove Receipt {{ $currentMonthPayment->receipt_no }}."
                                                  data-confirm-item="{{ $enrollment->student->full_name }} — {{ $currentMonth }}"
                                                  data-confirm-button="Yes, Revert Payment">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="px-2 py-1 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-[11px] font-bold border border-rose-200 inline-flex items-center gap-1 transition-colors cursor-pointer"
                                                        title="Revert Wrong Payment Mark">
                                                    <i class="fa-solid fa-rotate-left text-[10px]"></i>
                                                    <span>Revert</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @elseif($isDue)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        <i class="fa-solid fa-clock text-amber-600"></i>
                                        <span>Due ({{ $attendedDays }}/4 days)</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        <i class="fa-regular fa-calendar-check text-slate-400"></i>
                                        <span>{{ $attendedDays }}/4 days (&lt;2)</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Guardian Info -->
                            <td class="py-3.5 px-4 text-slate-600">
                                <p class="font-semibold text-slate-800">{{ $enrollment->student->guardian_name }}</p>
                                <p class="text-slate-500 font-mono">{{ $enrollment->student->guardian_phone }}</p>
                            </td>

                            <!-- Actions -->
                            <td class="py-3.5 px-4 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- View Attendance Calendar Button -->
                                    <button type="button"
                                            @click="openStudentCalendar({{ $enrollment->student_id }}, '{{ addslashes($enrollment->student->full_name) }}')"
                                            class="px-2.5 py-1.5 rounded-lg bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs border border-emerald-200 transition-colors flex items-center gap-1.5 shadow-2xs"
                                            title="View Attendance Calendar">
                                        <i class="fa-regular fa-calendar-days text-emerald-600"></i>
                                        <span>Attendance</span>
                                    </button>

                                    <!-- View Paper Results Graph -->
                                    <a href="{{ route('teacher.papers.student-graph', [$classRoom, $enrollment->student]) }}"
                                       class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 font-bold text-xs border border-amber-200 transition-colors flex items-center gap-1 shadow-2xs"
                                       title="View Paper Marks & Graph">
                                        <i class="fa-solid fa-chart-line text-amber-600"></i>
                                        <span>Marks</span>
                                    </a>

                                    <!-- Edit Student & Fee Card Button -->
                                    <button type="button"
                                            @click="openEditStudent(@js([
                                                'id' => $enrollment->student->id,
                                                'full_name' => $enrollment->student->full_name,
                                                'gender' => $enrollment->student->gender ?? 'male',
                                                'admission_number' => $enrollment->student->admission_number,
                                                'contact_number' => $enrollment->student->contact_number,
                                                'guardian_name' => $enrollment->student->guardian_name,
                                                'guardian_phone' => $enrollment->student->guardian_phone,
                                                'fee_card_type' => $enrollment->fee_card_type ?? 'full',
                                                'avatar_url' => $enrollment->student->avatar_url,
                                                'has_photo' => ! empty($enrollment->student->photo_path),
                                                'update_url' => route('teacher.classes.students.update', [$classRoom, $enrollment->student]),
                                            ]))"
                                            class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 transition-colors flex items-center gap-1 cursor-pointer"
                                            title="Edit Student Details & Fee Card">
                                        <i class="fa-solid fa-pen-to-square"></i>
                                        <span>Edit</span>
                                    </button>

                                    <!-- Print ID Pass -->
                                    <a href="{{ route('public.pass', $enrollment->qr_token) }}" target="_blank"
                                       class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs border border-indigo-200 transition-colors flex items-center gap-1"
                                       title="View & Print ID Pass">
                                        <i class="fa-solid fa-id-card"></i>
                                        <span>Pass</span>
                                    </a>

                                    <!-- Remove Student -->
                                    <form action="{{ route('teacher.classes.students.remove', [$classRoom, $enrollment->student]) }}" method="POST"
                                          data-confirm-title="Remove Student from Class?"
                                          data-confirm-message="This student will be unenrolled from {{ $classRoom->name }}."
                                          data-confirm-item="{{ $enrollment->student->full_name }} ({{ $enrollment->student->admission_number }})"
                                          data-confirm-button="Remove Student">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer"
                                                title="Remove from class">
                                            <i class="fa-solid fa-trash-can text-sm"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-500">
                                <i class="fa-solid fa-user-slash text-2xl text-slate-300 mb-2 block"></i>
                                <span>No students enrolled in this class yet. Share the registration link or add students manually.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Add Student Manually Modal -->
    <div x-show="addStudentModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        
        <div @click.away="addStudentModal = false" 
             class="w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
            
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Manually Enroll Student</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Enroll an existing registered student or create a brand new student</p>
                </div>
                <button @click="addStudentModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <!-- Mode Switcher Tabs -->
            <div class="p-4 bg-slate-50 border-b border-slate-100 flex gap-2">
                <button type="button" @click="manualMode = 'new'"
                        class="flex-1 py-2 rounded-xl text-xs font-bold transition-all"
                        :class="manualMode === 'new' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'">
                    <i class="fa-solid fa-user-plus mr-1"></i> Register New Student
                </button>
                <button type="button" @click="manualMode = 'existing'"
                        class="flex-1 py-2 rounded-xl text-xs font-bold transition-all"
                        :class="manualMode === 'existing' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white text-slate-600 hover:bg-slate-100 border border-slate-200'">
                    <i class="fa-solid fa-list mr-1"></i> Select Existing Student
                </button>
            </div>

            <form action="{{ route('teacher.classes.students.manual', $classRoom) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="mode" :value="manualMode">

                <!-- Mode 1: Register New Student -->
                <template x-if="manualMode === 'new'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Full Name *</label>
                            <input type="text" name="full_name" required placeholder="e.g. Liam Chen"
                                   class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                        </div>

                        <!-- Gender & Default Avatar Selection -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Gender & Avatar *</label>
                            <div class="grid grid-cols-2 gap-3">
                                <!-- Male Choice -->
                                <label class="cursor-pointer border-2 rounded-xl p-3 flex items-center gap-3 transition-all"
                                       :class="studentGender === 'male' ? 'border-indigo-600 bg-indigo-50/60 shadow-xs' : 'border-slate-200 bg-white hover:bg-slate-50'">
                                    <input type="radio" name="gender" value="male" x-model="studentGender" class="sr-only">
                                    <img src="{{ asset('images/avatars/male.svg') }}" alt="Boy" class="w-10 h-10 rounded-full border border-indigo-200 bg-white p-0.5 shrink-0 shadow-xs">
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">Boy / Male</p>
                                        <p class="text-[10px] text-slate-500">Default Avatar</p>
                                    </div>
                                    <i class="fa-solid fa-circle-check ml-auto text-indigo-600" x-show="studentGender === 'male'"></i>
                                </label>

                                <!-- Female Choice -->
                                <label class="cursor-pointer border-2 rounded-xl p-3 flex items-center gap-3 transition-all"
                                       :class="studentGender === 'female' ? 'border-pink-500 bg-pink-50/60 shadow-xs' : 'border-slate-200 bg-white hover:bg-slate-50'">
                                    <input type="radio" name="gender" value="female" x-model="studentGender" class="sr-only">
                                    <img src="{{ asset('images/avatars/female.svg') }}" alt="Girl" class="w-10 h-10 rounded-full border border-pink-200 bg-white p-0.5 shrink-0 shadow-xs">
                                    <div>
                                        <p class="text-xs font-bold text-slate-900">Girl / Female</p>
                                        <p class="text-[10px] text-slate-500">Default Avatar</p>
                                    </div>
                                    <i class="fa-solid fa-circle-check ml-auto text-pink-600" x-show="studentGender === 'female'"></i>
                                </label>
                            </div>
                        </div>

                        <!-- Optional Photo / Thumbnail Upload with Live Preview -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Custom Photo / Thumbnail (Optional)</label>
                            <div class="flex items-center gap-4 p-3 rounded-xl border border-dashed border-slate-300 bg-slate-50/70">
                                <!-- Preview Image -->
                                <div class="w-14 h-14 rounded-full overflow-hidden border-2 border-indigo-500/40 bg-white shadow-xs shrink-0 flex items-center justify-center">
                                    <template x-if="photoPreview">
                                        <img :src="photoPreview" class="w-full h-full object-cover">
                                    </template>
                                    <template x-if="!photoPreview">
                                        <img :src="studentGender === 'female' ? '{{ asset('images/avatars/female.svg') }}' : '{{ asset('images/avatars/male.svg') }}'" class="w-full h-full object-cover" onerror="this.onerror=null; this.src='{{ asset('images/avatars/male.svg') }}';">
                                    </template>
                                </div>

                                <div class="flex-1 min-w-0">
                                    <!-- Camera Direct Input (opens mobile camera directly on Android & iOS) -->
                                    <input type="file" id="photo_manual_camera" accept="image/*" capture="environment" class="sr-only"
                                           @change="compressAndSetPhoto($event.target, 'photo_manual_base64', (url) => { photoPreview = url; })">
                                    <!-- Gallery Picker Input -->
                                    <input type="file" name="photo" id="photo_manual" accept="image/*" class="sr-only"
                                           @change="compressAndSetPhoto($event.target, 'photo_manual_base64', (url) => { photoPreview = url; })">
                                    <input type="hidden" name="photo_base64" id="photo_manual_base64">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <label for="photo_manual_camera" class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-xs cursor-pointer transition-colors flex items-center gap-1.5">
                                            <i class="fa-solid fa-camera"></i>
                                            <span>Take Photo</span>
                                        </label>
                                        <label for="photo_manual" class="px-3 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold border border-indigo-200 cursor-pointer transition-colors flex items-center gap-1.5">
                                            <i class="fa-solid fa-images text-indigo-600"></i>
                                            <span>Gallery</span>
                                        </label>
                                        <button type="button" x-show="photoPreview" @click="photoPreview = null; document.getElementById('photo_manual').value = ''; document.getElementById('photo_manual_camera').value = ''; document.getElementById('photo_manual_base64').value = '';" 
                                                class="text-xs text-rose-600 hover:text-rose-800 font-semibold p-1 cursor-pointer">
                                            <i class="fa-solid fa-trash-can"></i> Clear
                                        </button>
                                    </div>
                                    <p class="text-[11px] text-slate-400 mt-1">Take a live camera photo or pick from gallery — automatically converted & compressed to JPEG.</p>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Contact Number / WhatsApp *</label>
                            <input type="tel" name="contact_number" required placeholder="e.g. +1 555-0103"
                                   class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Guardian Name *</label>
                                <input type="text" name="guardian_name" required placeholder="e.g. David Chen"
                                       class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                            </div>

                            <div>
                                <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Guardian Phone *</label>
                                <input type="tel" name="guardian_phone" required placeholder="e.g. +1 555-0203"
                                       class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Custom Admission No. (Optional)</label>
                            <input type="text" name="admission_number" placeholder="Leave blank to auto-generate"
                                   class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                        </div>
                    </div>
                </template>

                <!-- Fee Card Type (Applies to both New & Existing Student Enrollments) -->
                <div class="pt-1">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Fee Card Type (Full / Half / Free)</label>
                    <select name="fee_card_type" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm font-semibold">
                        <option value="full" selected>Full Card — LKR {{ number_format($classRoom->monthly_fee, 2) }} / month (100%)</option>
                        <option value="half">Half Card — LKR {{ number_format($classRoom->monthly_fee / 2, 2) }} / month (50%)</option>
                        <option value="free">Free Card — LKR 0.00 (Exempt from payment)</option>
                    </select>
                </div>

                <!-- Mode 2: Select Existing Student -->
                <template x-if="manualMode === 'existing'">
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Select Student *</label>
                            @if($otherStudents->isNotEmpty())
                                <select name="student_id" class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                                    <option value="">-- Choose existing registered student --</option>
                                    @foreach($otherStudents as $other)
                                        <option value="{{ $other->id }}">
                                            {{ $other->admission_number }} - {{ $other->full_name }} ({{ $other->contact_number }})
                                        </option>
                                    @endforeach
                                </select>
                            @else
                                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-500 text-center">
                                    All available students are already enrolled in this class! Use "Register New Student" to add new students.
                                </div>
                            @endif
                        </div>
                    </div>
                </template>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="addStudentModal = false" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-md shadow-indigo-600/30">Enroll Student</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Class Settings Modal -->
    <div x-show="editClassModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        
        <div @click.away="editClassModal = false" 
             class="w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
            
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Edit Class Configuration</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Update class title, grade level, and monthly fee</p>
                </div>
                <button @click="editClassModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('teacher.classes.update', $classRoom) }}" method="POST" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Class Name *</label>
                    <input type="text" name="name" value="{{ $classRoom->name }}" required
                           class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Institute / Hall Name (Optional)</label>
                    <input type="text" name="institute_name" value="{{ $classRoom->institute_name }}" placeholder="e.g. Sipsara Institute, Gampaha"
                           class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Grade Level *</label>
                        <input type="text" name="grade_level" value="{{ $classRoom->grade_level }}" required
                               class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Monthly Fee (LKR) *</label>
                        <input type="number" step="0.01" min="0" name="monthly_fee" value="{{ $classRoom->monthly_fee }}" required
                               class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                    </div>
                </div>

                <div class="pt-2">
                    <label class="flex items-center gap-2 cursor-pointer text-xs font-semibold text-slate-700">
                        <input type="checkbox" name="is_registration_open" value="1" {{ $classRoom->is_registration_open ? 'checked' : '' }} class="w-4 h-4 rounded text-indigo-600 border-slate-300 focus:ring-indigo-500/20">
                        <span>Allow Public Self-Registration via Join Link</span>
                    </label>
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="editClassModal = false" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-md shadow-indigo-600/30">Save Changes</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Student Attendance Calendar Modal -->
    <div x-show="calendarModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @keydown.escape.window="calendarModal = false"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-6"
         style="display: none;">
        
        <div @click.away="calendarModal = false" 
             class="w-full max-w-5xl bg-slate-50 rounded-3xl shadow-2xl border border-slate-200 overflow-hidden my-auto max-h-[92vh] flex flex-col">
            
            <!-- Modal Top Header Bar -->
            <div class="px-5 py-3.5 border-b border-slate-200/80 flex items-center justify-between bg-white shrink-0">
                <div class="flex items-center gap-2.5">
                    <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-sm font-bold border border-indigo-200/80">
                        <i class="fa-regular fa-calendar-days"></i>
                    </div>
                    <div>
                        <h3 class="text-sm sm:text-base font-extrabold text-slate-900 flex items-center gap-2">
                            <span>Attendance Calendar</span>
                            <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-indigo-100 text-indigo-700" x-text="calendarStudentName"></span>
                        </h3>
                        <p class="text-[11px] text-slate-500">Student session attendance, punctuality & fee records</p>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <template x-if="calendarStudentId">
                        <a :href="'{{ url('/teacher/classes/' . $classRoom->id . '/students') }}/' + calendarStudentId + '/attendance?month=' + calendarMonth"
                           target="_blank"
                           class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-50 text-slate-700 text-xs font-bold border border-slate-200 flex items-center gap-1.5 transition-colors shadow-2xs"
                           title="Open full page view in a new tab">
                            <i class="fa-solid fa-arrow-up-right-from-square text-indigo-600"></i>
                            <span class="hidden sm:inline">Open Full Page</span>
                        </a>
                    </template>

                    <button @click="calendarModal = false" 
                            class="w-8 h-8 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-500 hover:text-slate-700 flex items-center justify-center transition-colors"
                            title="Close Calendar">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>
            </div>

            <!-- Modal Body with Scroll -->
            <div class="p-4 sm:p-6 overflow-y-auto flex-1">
                <!-- Loading State Spinner -->
                <div x-show="calendarLoading" class="py-20 text-center">
                    <div class="inline-block w-10 h-10 border-4 border-indigo-600 border-t-transparent rounded-full animate-spin mb-3"></div>
                    <p class="text-sm font-bold text-slate-800">Loading Attendance Calendar...</p>
                    <p class="text-xs text-slate-400 mt-1">Retrieving daily check-ins and fee status</p>
                </div>

                <!-- Loaded Dynamic HTML Content -->
                <div x-show="!calendarLoading" x-html="calendarHtml"></div>
            </div>
        </div>
    </div>

    <!-- Edit Student Details & Fee Card Modal -->
    <div x-show="editStudentModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        <div @click.away="editStudentModal = false"
             class="w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-200 flex items-center justify-between bg-slate-50">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Edit Student & Fee Card</h3>
                    <p class="text-xs text-slate-500">Update student details or assign Full / Half / Free Card</p>
                </div>
                <button type="button" @click="editStudentModal = false" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form :action="editStudent.update_url" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                @csrf
                @method('PUT')

                <!-- Profile Photo Upload / Camera -->
                <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200">
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">Student Profile Photo</label>
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 rounded-2xl border-2 border-slate-200 overflow-hidden bg-white shrink-0 flex items-center justify-center shadow-xs">
                            <img :src="editPhotoPreview || (editRemovePhoto ? (editStudent.gender === 'female' ? '{{ asset('images/avatars/female.svg') }}' : '{{ asset('images/avatars/male.svg') }}') : editStudent.avatar_url)"
                                 class="w-full h-full object-cover" alt="Student Photo">
                        </div>
                        <div class="flex-1 min-w-0">
                            <input type="hidden" name="photo_base64" id="edit_student_photo_base64">
                            <input type="hidden" name="remove_photo" :value="editRemovePhoto ? '1' : '0'">
                            <input type="file" name="photo" id="edit_student_photo_file" accept="image/*" class="hidden"
                                   @change="editRemovePhoto = false; compressAndSetPhoto($event.target, 'edit_student_photo_base64', (url) => editPhotoPreview = url)">
                            <input type="file" id="edit_student_photo_camera" accept="image/*" capture="environment" class="hidden"
                                   @change="editRemovePhoto = false; compressAndSetPhoto($event.target, 'edit_student_photo_base64', (url) => editPhotoPreview = url)">

                            <div class="flex flex-wrap items-center gap-1.5">
                                <label for="edit_student_photo_camera"
                                       class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 shadow-xs transition-colors">
                                    <i class="fa-solid fa-camera"></i>
                                    <span>Camera</span>
                                </label>
                                <label for="edit_student_photo_file"
                                       class="px-3 py-1.5 rounded-lg bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-xs font-bold cursor-pointer inline-flex items-center gap-1.5 transition-colors">
                                    <i class="fa-solid fa-image"></i>
                                    <span>Gallery</span>
                                </label>
                                <button type="button"
                                        x-show="editPhotoPreview || (editStudent.has_photo && !editRemovePhoto)"
                                        @click="editPhotoPreview = null; editRemovePhoto = true; document.getElementById('edit_student_photo_file').value = ''; document.getElementById('edit_student_photo_camera').value = ''; document.getElementById('edit_student_photo_base64').value = '';"
                                        class="px-2.5 py-1.5 rounded-lg text-rose-600 hover:bg-rose-50 text-xs font-semibold cursor-pointer inline-flex items-center gap-1">
                                    <i class="fa-solid fa-trash-can"></i>
                                    <span>Remove</span>
                                </button>
                            </div>
                            <p class="text-[11px] text-slate-400 mt-1">Take a live photo or choose from gallery (auto-compressed to JPEG).</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Full Name *</label>
                        <input type="text" name="full_name" x-model="editStudent.full_name" required
                               class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Admission No. *</label>
                        <input type="text" name="admission_number" x-model="editStudent.admission_number" required
                               class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm font-mono">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Gender *</label>
                        <select name="gender" x-model="editStudent.gender" required
                                class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                            <option value="male">Male / Boy</option>
                            <option value="female">Female / Girl</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Contact Number / WhatsApp *</label>
                    <input type="tel" name="contact_number" x-model="editStudent.contact_number" required
                           class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Guardian Name *</label>
                        <input type="text" name="guardian_name" x-model="editStudent.guardian_name" required
                               class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Guardian Phone *</label>
                        <input type="tel" name="guardian_phone" x-model="editStudent.guardian_phone" required
                               class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                    </div>
                </div>

                <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200">
                    <label class="block text-xs font-bold uppercase tracking-wider text-amber-900 mb-1.5">
                        <i class="fa-solid fa-id-badge text-amber-600 mr-1"></i> Class Fee Card Type *
                    </label>
                    <select name="fee_card_type" x-model="editStudent.fee_card_type" required
                            class="w-full px-4 py-2.5 rounded-xl bg-white border border-amber-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm font-bold">
                        <option value="full">Full Card — LKR {{ number_format($classRoom->monthly_fee, 2) }} (100%)</option>
                        <option value="half">Half Card — LKR {{ number_format($classRoom->monthly_fee / 2, 2) }} (50%)</option>
                        <option value="free">Free Card — LKR 0.00 (No Fee / Exempt)</option>
                    </select>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" @click="editStudentModal = false"
                            class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold cursor-pointer">
                        Cancel
                    </button>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-bold shadow-md shadow-indigo-600/20 cursor-pointer">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Common Class WhatsApp Message Modal -->
    <div x-show="classWhatsappModal"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        <div @click.away="classWhatsappModal = false"
             class="w-full max-w-2xl bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-200 flex items-center justify-between bg-emerald-50/70">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center text-lg shadow-xs">
                        <i class="fa-brands fa-whatsapp"></i>
                    </div>
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">Class Common WhatsApp Message</h3>
                        <p class="text-xs text-slate-600">Send a common notice to <strong>{{ $classRoom->name }}</strong> students or copy for your WhatsApp group</p>
                    </div>
                </div>
                <button type="button" @click="classWhatsappModal = false" class="text-slate-400 hover:text-slate-600 p-1 cursor-pointer">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <div class="p-5 space-y-4 max-h-[78vh] overflow-y-auto">
                <!-- Quick Sinhala Templates -->
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Quick Sinhala Templates</label>
                    <div class="flex flex-wrap gap-1.5">
                        <button type="button" @click="applyWhatsappTemplate('notice')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-indigo-50 text-slate-700 hover:text-indigo-700 border border-slate-200 text-xs font-bold transition-colors cursor-pointer">
                            📢 පොදු දැනුම්දීම
                        </button>
                        <button type="button" @click="applyWhatsappTemplate('next_class')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-emerald-50 text-slate-700 hover:text-emerald-700 border border-slate-200 text-xs font-bold transition-colors cursor-pointer">
                            📅 ඊළඟ පන්තිය මතක් කිරීම
                        </button>
                        <button type="button" @click="applyWhatsappTemplate('absent')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-amber-50 text-slate-700 hover:text-amber-800 border border-slate-200 text-xs font-bold transition-colors cursor-pointer">
                            📚 නොපැමිණි සිසුන් සඳහා
                        </button>
                        <button type="button" @click="applyWhatsappTemplate('paper')"
                                class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-purple-50 text-slate-700 hover:text-purple-700 border border-slate-200 text-xs font-bold transition-colors cursor-pointer">
                            📝 ප්‍රශ්න පත්‍ර / විභාග දැනුම්දීම
                        </button>
                    </div>
                </div>

                <!-- Message Textarea -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600">Message Text (Sinhala / English)</label>
                        <button type="button"
                                @click="navigator.clipboard.writeText(broadcastMessage); copiedBroadcast = true; setTimeout(() => copiedBroadcast = false, 2500)"
                                class="px-3 py-1 rounded-lg bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold inline-flex items-center gap-1.5 transition-colors cursor-pointer">
                            <i :class="copiedBroadcast ? 'fa-solid fa-check text-emerald-400' : 'fa-solid fa-copy'"></i>
                            <span x-text="copiedBroadcast ? 'Copied for Group!' : 'Copy for WhatsApp Group'"></span>
                        </button>
                    </div>
                    <textarea x-model="broadcastMessage" rows="6"
                              class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 text-slate-800 text-xs leading-relaxed"></textarea>
                </div>

                <!-- Send Individually to Students -->
                <div class="border-t border-slate-200 pt-4">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-extrabold text-slate-800">Send to Individual Students ({{ $enrollments->filter(fn ($e) => $e->student->hasWhatsappNumber())->count() }} with WhatsApp)</span>
                        <span class="text-[11px] font-bold text-emerald-700" x-show="sentStudentIds.length > 0" x-text="sentStudentIds.length + ' sent'"></span>
                    </div>

                    <div class="divide-y divide-slate-100 max-h-56 overflow-y-auto border border-slate-200 rounded-xl">
                        @forelse($enrollments as $enrollment)
                            @php
                                $waPhone = $enrollment->student->whatsapp_phone;
                            @endphp
                            <div class="px-3.5 py-2.5 flex items-center justify-between gap-2 text-xs hover:bg-slate-50">
                                <div class="min-w-0">
                                    <p class="font-bold text-slate-900 truncate">{{ $enrollment->student->full_name }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono">{{ $enrollment->student->contact_number ?: $enrollment->student->guardian_phone ?: 'No phone' }}</p>
                                </div>
                                @if($waPhone)
                                    <a :href="'https://wa.me/{{ $waPhone }}?text=' + encodeURIComponent(broadcastMessage)"
                                       target="_blank" rel="noopener noreferrer"
                                       @click="if (!sentStudentIds.includes({{ $enrollment->student_id }})) sentStudentIds.push({{ $enrollment->student_id }})"
                                       class="px-3 py-1.5 rounded-lg font-bold text-xs inline-flex items-center gap-1.5 transition-colors shrink-0"
                                       :class="sentStudentIds.includes({{ $enrollment->student_id }}) ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-emerald-600 hover:bg-emerald-500 text-white shadow-xs'">
                                        <i :class="sentStudentIds.includes({{ $enrollment->student_id }}) ? 'fa-solid fa-check' : 'fa-brands fa-whatsapp'"></i>
                                        <span x-text="sentStudentIds.includes({{ $enrollment->student_id }}) ? 'Sent' : 'Send'"></span>
                                    </a>
                                @else
                                    <span class="text-[11px] text-slate-400 italic">No WhatsApp #</span>
                                @endif
                            </div>
                        @empty
                            <div class="p-4 text-center text-xs text-slate-400">No students enrolled yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<script>
function classDetailsManager() {
    return {
        addStudentModal: false,
        editClassModal: false,
        editStudentModal: false,
        classWhatsappModal: false,
        broadcastMessage: '',
        copiedBroadcast: false,
        sentStudentIds: [],
        editStudent: {
            id: null,
            full_name: '',
            gender: 'male',
            admission_number: '',
            contact_number: '',
            guardian_name: '',
            guardian_phone: '',
            fee_card_type: 'full',
            avatar_url: '',
            has_photo: false,
            update_url: ''
        },
        editPhotoPreview: null,
        editRemovePhoto: false,
        manualMode: 'new',
        studentGender: 'male',
        photoPreview: null,
        calendarModal: false,
        calendarLoading: false,
        calendarStudentId: null,
        calendarStudentName: '',
        calendarMonth: '{{ $currentMonth }}',
        calendarHtml: '',

        openEditStudent(studentData) {
            this.editStudent = { ...studentData };
            this.editPhotoPreview = null;
            this.editRemovePhoto = false;
            const fileEl = document.getElementById('edit_student_photo_file');
            const camEl = document.getElementById('edit_student_photo_camera');
            const b64El = document.getElementById('edit_student_photo_base64');
            if (fileEl) fileEl.value = '';
            if (camEl) camEl.value = '';
            if (b64El) b64El.value = '';
            this.editStudentModal = true;
        },

        openClassWhatsapp() {
            if (!this.broadcastMessage) {
                this.applyWhatsappTemplate('notice');
            }
            this.classWhatsappModal = true;
        },

        applyWhatsappTemplate(type) {
            const className = @js($classRoom->name);
            const institutePart = @js($classRoom->institute_name ? ' (' . $classRoom->institute_name . ')' : '');
            const teacherName = @js($classRoom->teacher?->name ?? 'ගුරුභවතා');

            if (type === 'next_class') {
                this.broadcastMessage = `📅 *පන්ති පැමිණීම පිළිබඳ දැනුම්දීමයි*\n\nආදරණීය දෙමාපියන් සහ සිසු දරුවන් වෙත,\n\n*${className}*${institutePart} පන්තිය සුපුරුදු පරිදි ඉදිරි පන්ති දිනයේදී පැවැත්වේ. අවශ්‍ය පොත්පත් සහ නිබන්ධන සමඟ නියමිත වේලාවට සහභාගී වන ලෙස කාරුණිකව දැනුම් දෙමු.\n\n👨‍🏫 ගුරුභවතා: ${teacherName}\nස්තූතියි! 🙏`;
            } else if (type === 'absent') {
                this.broadcastMessage = `📚 *පන්ති පැමිණීම පිළිබඳ කාරුණික සිහිකැඳවීමයි*\n\nආදරණීය දෙමාපියන් සහ සිසු දරුවන් වෙත,\n\nපසුගිය *${className}*${institutePart} පන්තියට සහභාගී වීමට නොහැකි වූ සිසු දරුවන්, අධ්‍යාපන කටයුතු අතපසු නොවී සාර්ථකව ඉදිරියට ගෙන යාම සඳහා ඉදිරි පන්ති දිනයේදී අනිවාර්යයෙන්ම සහභාගී වීමට උත්සාහ කරන ලෙස ආදරයෙන් දැනුම් දෙමු.\n\n👨‍🏫 ගුරුභවතා: ${teacherName}\nසාර්ථක අධ්‍යාපන ගමනකට සුභ පැතුම්! 🙏`;
            } else if (type === 'paper') {
                this.broadcastMessage = `📝 *ප්‍රශ්න පත්‍ර / ඇගයීම් දැනුම්දීමයි*\n\nආදරණීය දෙමාපියන් සහ සිසු දරුවන් වෙත,\n\n*${className}*${institutePart} පන්තියේ ඉදිරි දිනයේදී විශේෂ ප්‍රශ්න පත්‍ර ඇගයීමක් පැවැත්වේ. සියලුම සිසු දරුවන් ඒ සඳහා හොඳින් සූදානම් වී නියමිත වේලාවට පැමිණෙන ලෙස දැනුම් දෙමු.\n\n👨‍🏫 ගුරුභවතා: ${teacherName}\nසුභ පැතුම්! 🙏`;
            } else {
                this.broadcastMessage = `📢 *විශේෂ දැනුම්දීමයි - ${className}*${institutePart}\n\nආදරණීය දෙමාපියන් සහ සිසු දරුවන් වෙත,\n\n(ඔබගේ පණිවිඩය මෙහි සටහන් කරන්න...)\n\n👨‍🏫 ගුරුභවතා: ${teacherName}\nස්තූතියි! 🙏`;
            }
        },

        openStudentCalendar(studentId, studentName = '', month = null) {
            this.calendarStudentId = studentId;
            if (studentName) {
                this.calendarStudentName = studentName;
            }
            this.calendarMonth = month || this.calendarMonth || '{{ $currentMonth }}';
            this.calendarModal = true;
            this.calendarLoading = true;
            this.calendarHtml = '';

            fetch(`{{ url('/teacher/classes/' . $classRoom->id . '/students') }}/${studentId}/attendance?month=${this.calendarMonth}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            })
            .then(res => {
                if (!res.ok) throw new Error('HTTP ' + res.status);
                return res.json();
            })
            .then(data => {
                this.calendarHtml = data.html;
                if (data.student_name) {
                    this.calendarStudentName = data.student_name;
                }
                this.calendarLoading = false;
            })
            .catch(err => {
                console.error(err);
                this.calendarHtml = '<div class="p-8 text-center text-rose-600"><i class="fa-solid fa-triangle-exclamation text-3xl mb-2"></i><p class="font-bold">Failed to load calendar data. Please try again.</p></div>';
                this.calendarLoading = false;
            });
        }
    };
}

window.switchStudentCalendar = function(studentId, month) {
    window.dispatchEvent(new CustomEvent('load-student-calendar', {
        detail: { studentId: studentId, month: month }
    }));
};

function compressAndSetPhoto(fileInput, base64InputId, previewCallback) {
    if (!fileInput || !fileInput.files || !fileInput.files[0]) {
        return;
    }

    const file = fileInput.files[0];
    if (!file.type.match(/^image\//)) {
        return;
    }

    const reader = new FileReader();
    reader.onload = function(e) {
        const img = new Image();
        img.onload = function() {
            const maxDim = 800;
            let width = img.width;
            let height = img.height;

            if (width > maxDim || height > maxDim) {
                if (width > height) {
                    height = Math.round((height * maxDim) / width);
                    width = maxDim;
                } else {
                    width = Math.round((width * maxDim) / height);
                    height = maxDim;
                }
            }

            const canvas = document.createElement('canvas');
            canvas.width = width;
            canvas.height = height;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(img, 0, 0, width, height);

            const dataUrl = canvas.toDataURL('image/jpeg', 0.85);
            previewCallback(dataUrl);

            const base64Input = document.getElementById(base64InputId);
            if (base64Input) {
                base64Input.value = dataUrl;
                // Clear raw file input so large or HEIC/AVIF phone images aren't rejected by server MIME validation
                fileInput.value = '';
            }
        };
        img.src = e.target.result;
    };
    reader.readAsDataURL(file);
}
</script>
@endsection
