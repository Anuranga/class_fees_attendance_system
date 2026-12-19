@extends('layouts.app')

@section('title', 'Fee Collection & Cash Tracking')
@section('page-title', 'Cash Collection & Fee Tracking')
@section('page-subtitle', 'Track student fee statuses, record cash collections, and issue instant receipts')

@section('content')
<div class="space-y-6" x-data="{
    collectModal: false,
    selectedStudentId: '',
    selectedClassId: '{{ $selectedClassId ?: ($classes->first()?->id ?? '') }}',
    selectedAmount: '{{ $classes->first()?->monthly_fee ?? 0 }}',
    paymentMonth: '{{ $selectedMonth }}',
    dueMonths: [],
    loadingDue: false,
    async checkDueMonths() {
        if (!this.selectedClassId || !this.selectedStudentId) {
            this.dueMonths = [];
            return;
        }
        this.loadingDue = true;
        try {
            const params = new URLSearchParams({
                class_id: this.selectedClassId,
                student_id: this.selectedStudentId,
                month: this.paymentMonth || '{{ $selectedMonth }}'
            });
            const res = await fetch('{{ route('teacher.fees.due-months') }}?' + params.toString(), {
                headers: { 'Accept': 'application/json' }
            });
            if (res.ok) {
                const data = await res.json();
                this.dueMonths = data.due_months || [];
                if (data.monthly_fee !== undefined) {
                    this.selectedAmount = data.monthly_fee;
                }
            } else {
                this.dueMonths = [];
            }
        } catch (e) {
            this.dueMonths = [];
        } finally {
            this.loadingDue = false;
        }
    },
    openCollect(classId, studentId, amount) {
        this.selectedClassId = String(classId);
        this.selectedStudentId = String(studentId);
        this.selectedAmount = amount;
        this.paymentMonth = '{{ $selectedMonth }}';
        this.collectModal = true;
        this.checkDueMonths();
    }
}">

    <!-- Top Filter & Action Bar -->
    <div class="rounded-2xl bg-white border border-slate-200/80 p-6 shadow-xs flex flex-col lg:flex-row lg:items-center justify-between gap-6">
        <div>
            <h1 class="text-xl font-black text-slate-900">Billing Cycle: {{ \Carbon\Carbon::createFromFormat('Y-m', $selectedMonth)->format('F Y') }}</h1>
            <p class="text-xs text-slate-500 mt-1">Review student payment status or filter by specific classes and months</p>
        </div>

        <!-- Filter Controls -->
        <form action="{{ route('teacher.fees.index') }}" method="GET" class="flex flex-wrap items-center gap-3">
            <!-- Class Dropdown -->
            <select name="class_id" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                <option value="">All My Classes</option>
                @foreach($classes as $c)
                    <option value="{{ $c->id }}" {{ $selectedClassId == $c->id ? 'selected' : '' }}>
                        {{ $c->name }} ({{ $c->grade_level }})
                    </option>
                @endforeach
            </select>

            <!-- Month Picker -->
            <input type="month" name="month" value="{{ $selectedMonth }}" 
                   class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">

            <!-- Status Filter -->
            <select name="status" class="px-3.5 py-2 rounded-xl border border-slate-300 text-xs font-semibold text-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20">
                <option value="all" {{ $selectedStatus === 'all' ? 'selected' : '' }}>All Statuses</option>
                <option value="paid" {{ $selectedStatus === 'paid' ? 'selected' : '' }}>Paid Only</option>
                <option value="pending" {{ $selectedStatus === 'pending' ? 'selected' : '' }}>Pending Only</option>
            </select>

            <button type="submit" class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-white text-xs font-bold shadow-xs transition-all">
                Filter
            </button>

            <!-- Quick Log Modal Trigger -->
            <button type="button" @click="collectModal = true"
                    class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30 flex items-center gap-1.5 transition-all">
                <i class="fa-solid fa-plus"></i>
                <span>Log Cash Fee</span>
            </button>
        </form>
    </div>

    <!-- Summary Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="rounded-2xl bg-white p-5 border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Expected</span>
            <p class="text-2xl font-black text-slate-900 mt-1">LKR {{ number_format($totalPotential, 2) }}</p>
            <p class="text-[11px] text-slate-500 mt-0.5">Based on enrolled active students</p>
        </div>

        <div class="rounded-2xl bg-white p-5 border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-emerald-600">Collected Cash</span>
            <p class="text-2xl font-black text-emerald-700 mt-1">LKR {{ number_format($totalCollected, 2) }}</p>
            <p class="text-[11px] text-emerald-600 mt-0.5 font-semibold">{{ $paidCount }} Students Paid</p>
        </div>

        <div class="rounded-2xl bg-white p-5 border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-amber-600">Outstanding Balance</span>
            <p class="text-2xl font-black text-amber-700 mt-1">LKR {{ number_format(max(0, $totalPotential - $totalCollected), 2) }}</p>
            <p class="text-[11px] text-amber-600 mt-0.5 font-semibold">{{ $pendingCount }} Students Pending</p>
        </div>

        <div class="rounded-2xl bg-white p-5 border border-slate-200/80 shadow-xs">
            <span class="text-[11px] font-bold uppercase tracking-wider text-indigo-600">Collection Rate</span>
            @php
                $rate = $totalPotential > 0 ? round(($totalCollected / $totalPotential) * 100, 1) : 0;
            @endphp
            <p class="text-2xl font-black text-indigo-700 mt-1">{{ min(100, $rate) }}%</p>
            <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2 overflow-hidden">
                <div class="bg-indigo-600 h-1.5 rounded-full" style="width: {{ min(100, $rate) }}%"></div>
            </div>
        </div>
    </div>

    <!-- Courteous Fee Reminders Panel (Last Month Unpaid OR 3rd Week+ Current Month Unpaid) -->
    <div class="rounded-2xl bg-white border {{ $reminderQueue->isNotEmpty() ? 'border-amber-200/90' : 'border-emerald-200/80' }} shadow-xs overflow-hidden" x-data="{ remindersOpen: {{ $reminderQueue->isNotEmpty() ? 'true' : 'false' }} }">
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 {{ $reminderQueue->isNotEmpty() ? 'bg-gradient-to-r from-amber-50/80 via-orange-50/40 to-white border-b border-amber-100' : 'bg-emerald-50/40' }}">
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl {{ $reminderQueue->isNotEmpty() ? 'bg-amber-100 text-amber-700 border border-amber-200' : 'bg-emerald-100 text-emerald-700 border border-emerald-200' }} flex items-center justify-center text-lg shrink-0">
                    <i class="fa-brands fa-whatsapp"></i>
                </div>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="text-base font-extrabold text-slate-900">Courteous Fee Reminders (Sinhala WhatsApp)</h2>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-extrabold {{ $reminderQueue->isNotEmpty() ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-emerald-100 text-emerald-800 border border-emerald-200' }}">
                            {{ $reminderQueue->count() }} Student(s)
                        </span>
                    </div>
                    <p class="text-xs text-slate-600 mt-0.5">
                        Flags unpaid students <strong>registered on/before the month</strong> who attended <strong>2+ days</strong> (standard 4-day cycle) for <strong>Last Month ({{ $lastMonthLabel }})</strong> or <strong>Current Month ({{ $currentMonthLabel }})</strong>. Free Card students are excluded automatically.
                    </p>
                </div>
            </div>

            @if($reminderQueue->isNotEmpty())
                <button type="button" @click="remindersOpen = !remindersOpen"
                        class="px-3.5 py-2 rounded-xl bg-white hover:bg-amber-50 text-amber-800 border border-amber-200 text-xs font-bold inline-flex items-center gap-1.5 shrink-0 transition-colors cursor-pointer">
                    <i class="fa-solid" :class="remindersOpen ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                    <span x-text="remindersOpen ? 'Hide Reminders' : 'Show Reminders'"></span>
                </button>
            @endif
        </div>

        @if($reminderQueue->isNotEmpty())
            <div x-show="remindersOpen" class="overflow-x-auto">
                <table class="w-full text-left border-collapse min-w-[720px]">
                    <thead class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="py-3 px-4">Student</th>
                            <th class="py-3 px-4">Class / Batch</th>
                            <th class="py-3 px-4">Reminder Reason</th>
                            <th class="py-3 px-4">Due Amount</th>
                            <th class="py-3 px-4 text-right">Send Courteous Reminder</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach($reminderQueue as $item)
                            <tr class="hover:bg-amber-50/30 transition-colors" x-data="{ copied: false }">
                                <td class="py-3 px-4">
                                    <p class="font-bold text-slate-900">{{ $item->student->full_name }}</p>
                                    <p class="text-[11px] text-slate-400 font-mono">{{ $item->student->admission_number }} &bull; {{ $item->student->contact_number ?: $item->student->guardian_phone }}</p>
                                </td>
                                <td class="py-3 px-4 font-semibold text-slate-700">
                                    {{ $item->class->name }}
                                    <span class="text-[10px] text-slate-400 block font-normal">{{ $item->class->grade_level }}</span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex flex-wrap gap-1">
                                        @if($item->fee_card_type === 'half')
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                                Half Card (50%)
                                            </span>
                                        @endif
                                        @if($item->last_month_unpaid)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-800 border border-rose-200">
                                                Last Month ({{ $lastMonthLabel }}) &bull; {{ $item->last_month_attended }}d attended
                                            </span>
                                        @endif
                                        @if($item->current_month_third_week_unpaid)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                                Current Month ({{ $currentMonthLabel }}) &bull; {{ $item->current_month_attended }}/4d attended
                                            </span>
                                        @endif
                                    </div>
                                </td>
                                <td class="py-3 px-4 font-mono font-bold text-slate-800">
                                    LKR {{ number_format($item->amount_due, 2) }}
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if($item->whatsapp_url)
                                            <a href="{{ $item->whatsapp_url }}" target="_blank" rel="noopener noreferrer"
                                               class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-xs inline-flex items-center gap-1.5 transition-all"
                                               title="Send respectful Sinhala reminder via WhatsApp">
                                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                                <span>Send Reminder</span>
                                            </a>
                                        @else
                                            <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-400 text-[11px] font-semibold">No WhatsApp #</span>
                                        @endif

                                        <button type="button"
                                                @click="navigator.clipboard.writeText(@js($item->reminder_message)); copied = true; setTimeout(() => copied = false, 2000)"
                                                class="px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 inline-flex items-center gap-1 transition-colors cursor-pointer"
                                                title="Copy Sinhala reminder text">
                                            <i :class="copied ? 'fa-solid fa-check text-emerald-600' : 'fa-solid fa-copy'"></i>
                                            <span x-text="copied ? 'Copied' : 'Copy'"></span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Student Fee Status Roster -->
    <div class="rounded-2xl bg-white border border-slate-200/80 shadow-xs overflow-hidden">
        <div class="p-5 border-b border-slate-200/80 flex items-center justify-between">
            <div>
                <h2 class="text-base font-bold text-slate-900">Student Fee Roster ({{ $feeRecords->count() }})</h2>
                <p class="text-xs text-slate-500">Visual status indicators: Paid vs Pending for {{ $selectedMonth }}</p>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="py-3 px-4">Student & Class UID</th>
                        <th class="py-3 px-4">Class</th>
                        <th class="py-3 px-4">Monthly Fee</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Receipt & Paid Date</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-xs">
                    @forelse($feeRecords as $record)
                        <tr class="hover:bg-slate-50/60 transition-colors">
                            <!-- Student -->
                            <td class="py-3 px-4">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $record->student->avatar_url }}" alt="{{ $record->student->full_name }}" 
                                         class="w-8 h-8 rounded-full object-cover border border-slate-200 shadow-xs shrink-0 bg-slate-100"
                                         onerror="this.onerror=null; this.src='{{ asset('images/avatars/' . ($record->student->gender === 'female' ? 'female.svg' : 'male.svg')) }}';">
                                    <div>
                                        <p class="font-bold text-slate-900">{{ $record->student->full_name }}</p>
                                        <p class="text-[11px] text-slate-400 font-mono">{{ $record->student->admission_number }} &bull; UID: <span class="text-indigo-600">{{ $record->enrollment->student_class_uid }}</span></p>
                                    </div>
                                </div>
                            </td>

                            <!-- Class -->
                            <td class="py-3 px-4 font-medium text-slate-700">
                                {{ $record->class->name }}
                                <span class="text-[10px] text-slate-400 block font-normal">{{ $record->class->grade_level }}</span>
                            </td>

                            <!-- Monthly Fee -->
                            <td class="py-3 px-4 font-mono font-bold text-slate-800">
                                @if($record->is_free_card)
                                    <span class="text-emerald-700">LKR 0.00</span>
                                    <span class="block text-[10px] font-sans font-bold text-emerald-600">Free Card</span>
                                @elseif($record->is_half_card)
                                    <span>LKR {{ number_format($record->monthly_fee, 2) }}</span>
                                    <span class="block text-[10px] font-sans font-bold text-amber-700">Half Card (50%)</span>
                                @else
                                    LKR {{ number_format($record->monthly_fee, 2) }}
                                @endif
                            </td>

                            <!-- Visual Status Indicator -->
                            <td class="py-3 px-4">
                                @if($record->is_free_card)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-gift text-emerald-600"></i>
                                        <span>Free Card</span>
                                    </span>
                                @elseif($record->is_paid)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                                        <span>Paid</span>
                                    </span>
                                @elseif($record->is_due_for_month)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                        <i class="fa-solid fa-clock text-amber-600"></i>
                                        <span>Due ({{ $record->attended_days }}/4d)</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600 border border-slate-200">
                                        <i class="fa-regular fa-calendar-check text-slate-400"></i>
                                        <span>Not Due ({{ $record->attended_days }}/4d)</span>
                                    </span>
                                @endif
                            </td>

                            <!-- Receipt Info -->
                            <td class="py-3 px-4">
                                @if($record->is_paid)
                                    <p class="font-mono font-semibold text-indigo-700 text-[11px]">{{ $record->payment->receipt_no }}</p>
                                    <p class="text-[10px] text-slate-400">{{ $record->payment->paid_date->format('M d, Y') }} &bull; Cash</p>
                                @else
                                    <span class="text-slate-400 italic text-[11px]">Uncollected</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="py-3 px-4 text-right">
                                @if($record->is_paid)
                                    @php
                                        $waUrl = $record->payment->whatsappUrl();
                                    @endphp
                                    <div class="flex items-center justify-end gap-1.5">
                                        @if($waUrl)
                                            <a href="{{ $waUrl }}" target="_blank" rel="noopener noreferrer"
                                               class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-xs transition-colors flex items-center gap-1"
                                               title="Send WhatsApp Payment Confirmation">
                                                <i class="fa-brands fa-whatsapp text-sm"></i>
                                                <span>WhatsApp</span>
                                            </a>
                                        @endif

                                        <a href="{{ route('teacher.fees.receipt', $record->payment) }}" 
                                           class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs border border-indigo-200 transition-colors flex items-center gap-1"
                                           title="Print Receipt or Send WhatsApp Notification">
                                            <i class="fa-solid fa-receipt"></i>
                                            <span>Receipt</span>
                                        </a>

                                        <form action="{{ route('teacher.fees.destroy', $record->payment) }}" method="POST"
                                              data-confirm-title="Revert Monthly Payment?"
                                              data-confirm-message="This will revert the payment mark and remove the receipt from the fee ledger and daily cash book."
                                              data-confirm-item="Receipt {{ $record->payment->receipt_no }} — {{ $record->student->full_name }} ({{ $record->payment->payment_month }})"
                                              data-confirm-button="Yes, Revert Payment">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs border border-rose-200 transition-colors inline-flex items-center gap-1 cursor-pointer"
                                                    title="Revert Wrong Payment Mark">
                                                <i class="fa-solid fa-rotate-left"></i>
                                                <span>Revert</span>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        @if($record->reminder_url)
                                            <a href="{{ $record->reminder_url }}" target="_blank" rel="noopener noreferrer"
                                               class="px-2.5 py-1.5 rounded-lg bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 font-bold text-xs transition-colors inline-flex items-center gap-1"
                                               title="Send Courteous Sinhala Payment Reminder via WhatsApp">
                                                <i class="fa-brands fa-whatsapp text-emerald-600 text-sm"></i>
                                                <span>Remind</span>
                                            </a>
                                        @endif
                                        <button @click="openCollect('{{ $record->class->id }}', '{{ $record->student->id }}', '{{ $record->monthly_fee }}')"
                                                class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-xs transition-colors inline-flex items-center gap-1 cursor-pointer">
                                            <i class="fa-solid fa-hand-holding-dollar"></i>
                                            <span>Log Cash</span>
                                        </button>
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-slate-500">
                                No records match the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- SIMPLE FEE LOGGING MODAL -->
    <!-- Select Student -> Choose Billing Month (YYYY-MM) -> Enter Amount -> Save -->
    <div x-show="collectModal" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 overflow-y-auto bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4"
         style="display: none;">
        
        <div @click.away="collectModal = false" 
             class="w-full max-w-lg bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden">
            
            <div class="p-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-base font-bold text-slate-900">Log Cash Fee Payment</h3>
                    <p class="text-xs text-slate-500 mt-0.5">Select student, choose billing month, and record payment</p>
                </div>
                <button @click="collectModal = false" class="text-slate-400 hover:text-slate-600 p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form action="{{ route('teacher.fees.collect') }}" method="POST" class="p-6 space-y-4">
                @csrf

                <!-- Select Class -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Academic Class *</label>
                    <select name="class_id" x-model="selectedClassId" @change="checkDueMonths()" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" data-fee="{{ $c->monthly_fee }}">
                                {{ $c->name }} ({{ $c->grade_level }}) - LKR {{ number_format($c->monthly_fee, 2) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Select Student -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Select Enrolled Student *</label>
                    <select name="student_id" x-model="selectedStudentId" @change="checkDueMonths()" required
                            class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                        <option value="">-- Choose Student --</option>
                        @foreach($enrollments as $enr)
                            <option value="{{ $enr->student_id }}">
                                {{ $enr->student->full_name }} ({{ $enr->student_class_uid }} - {{ $enr->classRoom->name }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Missing / Due Previous Months Alert (Live Check with Attendance Links) -->
                <div x-show="loadingDue" class="p-3 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-500 flex items-center gap-2" style="display: none;">
                    <i class="fa-solid fa-spinner fa-spin text-indigo-500"></i>
                    <span>Checking previous months for missing payments...</span>
                </div>

                <div x-show="!loadingDue && dueMonths.length > 0"
                     class="p-3.5 rounded-xl bg-amber-50 border border-amber-300/80 space-y-2.5"
                     style="display: none;">
                    <div class="flex items-start gap-2.5">
                        <i class="fa-solid fa-triangle-exclamation text-amber-600 text-sm mt-0.5 shrink-0"></i>
                        <div class="text-xs text-amber-950">
                            <p class="font-extrabold">Missing / Due Previous Payments (<span x-text="dueMonths.length"></span> month(s))</p>
                            <p class="text-[11px] text-amber-800 mt-0.5">Review attendance for each due month to make arrangements or select a due month to collect first:</p>
                        </div>
                    </div>

                    <div class="space-y-1.5 max-h-40 overflow-y-auto pr-1">
                        <template x-for="due in dueMonths" :key="due.month">
                            <div class="flex flex-wrap items-center justify-between gap-2 bg-white rounded-lg px-3 py-2 border border-amber-200 text-xs">
                                <div>
                                    <span class="font-bold text-slate-900" x-text="due.label"></span>
                                    <span class="ml-1.5 px-2 py-0.5 rounded-full text-[10px] font-bold"
                                          :class="due.attended_days > 0 ? 'bg-rose-100 text-rose-700' : 'bg-slate-100 text-slate-500'"
                                          x-text="due.attended_days > 0 ? ('Attended ' + due.attended_days + ' day(s)') : '0 days attended'">
                                    </span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <a :href="due.attendance_url" target="_blank"
                                       class="px-2 py-1 rounded-md bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 font-bold text-[11px] inline-flex items-center gap-1 transition-colors"
                                       title="View student's attendance calendar for this month">
                                        <i class="fa-regular fa-calendar-days"></i>
                                        <span>View Attendance</span>
                                    </a>
                                    <button type="button"
                                            @click="paymentMonth = due.month; checkDueMonths()"
                                            class="px-2 py-1 rounded-md bg-amber-500 hover:bg-amber-600 text-white font-bold text-[11px] transition-colors cursor-pointer"
                                            title="Switch billing month to pay this due month">
                                        Pay This
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Billing Month (YYYY-MM) -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Billing Month (YYYY-MM) *</label>
                        <input type="month" name="payment_month" x-model="paymentMonth" @change="checkDueMonths()" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                    </div>

                    <!-- Amount -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Cash Amount (LKR) *</label>
                        <input type="number" step="0.01" min="0" name="amount" x-model="selectedAmount" required
                               class="w-full px-4 py-2.5 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-sm">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Payment Date</label>
                        <input type="date" name="paid_date" value="{{ date('Y-m-d') }}"
                               class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Payment Method</label>
                        <select name="payment_method" class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-xs">
                            <option value="cash" selected>Cash</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="online">Online</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1.5">Optional Notes / Remarks</label>
                    <input type="text" name="notes" placeholder="e.g. Paid in full at center"
                           class="w-full px-4 py-2 rounded-xl border border-slate-300 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-500/20 text-slate-800 text-xs">
                </div>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                    <button type="button" @click="collectModal = false" class="px-4 py-2 rounded-xl text-xs font-semibold text-slate-600 hover:bg-slate-100">Cancel</button>
                    <button type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-md shadow-emerald-600/30 flex items-center gap-2">
                        <i class="fa-solid fa-floppy-disk"></i>
                        <span>Save & Generate Receipt</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
