<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\ClassStudent;
use App\Models\Paper;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DailyCashBookAndPaperMarksTest extends TestCase
{
    use RefreshDatabase;

    private function createTeacher(string $email = 'teacher@test.lk'): User
    {
        return User::create([
            'name' => 'Mr. Perera',
            'email' => $email,
            'password' => Hash::make('password123'),
            'role' => 'teacher',
            'status' => 'active',
        ]);
    }

    private function createStudent(string $admissionNumber, string $fullName, string $gender = 'male'): Student
    {
        return Student::create([
            'admission_number' => $admissionNumber,
            'full_name' => $fullName,
            'gender' => $gender,
            'contact_number' => '0771001001',
            'guardian_name' => 'Parent of '.$fullName,
            'guardian_phone' => '0779998887',
        ]);
    }

    private function enrollStudent(ClassRoom $class, Student $student, string $uid): ClassStudent
    {
        return ClassStudent::create([
            'class_id' => $class->id,
            'student_id' => $student->id,
            'student_class_uid' => $uid,
            'qr_token' => 'qr-'.strtolower($uid),
            'status' => 'active',
        ]);
    }

    public function test_daily_sheet_displays_batch_wise_cash_book_and_present_absent_student_names(): void
    {
        $teacher = $this->createTeacher();
        $today = Carbon::today()->toDateString();

        $batchA = ClassRoom::create([
            'teacher_id' => $teacher->id,
            'name' => '2026 A/L Physics Batch A',
            'grade_level' => 'Grade 13',
            'monthly_fee' => 3000,
        ]);

        $batchB = ClassRoom::create([
            'teacher_id' => $teacher->id,
            'name' => '2026 A/L Physics Batch B',
            'grade_level' => 'Grade 13',
            'monthly_fee' => 2500,
        ]);

        $presentStudent = $this->createStudent('ADM-1001', 'Kasun Bandara', 'male');
        $absentStudent = $this->createStudent('ADM-1002', 'Nethmi Silva', 'female');
        $batchBStudent = $this->createStudent('ADM-1003', 'Sahan Jayasuriya', 'male');

        $this->enrollStudent($batchA, $presentStudent, 'PHY-A-001');
        $this->enrollStudent($batchA, $absentStudent, 'PHY-A-002');
        $this->enrollStudent($batchB, $batchBStudent, 'PHY-B-001');

        Attendance::create([
            'class_id' => $batchA->id,
            'student_id' => $presentStudent->id,
            'date' => $today,
            'check_in_time' => '08:15:00',
            'status' => 'present',
            'marked_by' => $teacher->id,
        ]);

        Payment::create([
            'class_id' => $batchA->id,
            'student_id' => $presentStudent->id,
            'teacher_id' => $teacher->id,
            'collected_by' => $teacher->id,
            'payment_type' => 'monthly',
            'amount' => 3000,
            'payment_month' => Carbon::now()->format('Y-m'),
            'paid_date' => $today,
            'receipt_no' => 'REC-0001',
            'payment_method' => 'cash',
        ]);

        Payment::create([
            'class_id' => $batchB->id,
            'student_id' => $batchBStudent->id,
            'teacher_id' => $teacher->id,
            'collected_by' => $teacher->id,
            'payment_type' => 'daily',
            'amount' => 1500,
            'payment_month' => Carbon::now()->format('Y-m'),
            'paid_date' => $today,
            'receipt_no' => 'REC-0002',
            'payment_method' => 'bank_transfer',
        ]);

        $response = $this->actingAs($teacher)->get(route('teacher.daily.sheet', ['date' => $today]));

        $response->assertOk();
        // Batch-wise Cash Book totals & Grand Total (3000 + 1500 = 4500)
        $response->assertSee('Daily Cash Book — Batch Wise & Total', false);
        $response->assertSee('2026 A/L Physics Batch A');
        $response->assertSee('2026 A/L Physics Batch B');
        $response->assertSee('3,000.00');
        $response->assertSee('1,500.00');
        $response->assertSee('4,500.00');

        // Present & Absent student names in Attendance Report
        $response->assertSee('Attendance Report — Present & Absent Student Names', false);
        $response->assertSee('Kasun Bandara');
        $response->assertSee('Nethmi Silva');
        $response->assertSee('Sahan Jayasuriya');
        $response->assertViewHas('attendanceCount', 1);
        $response->assertViewHas('absentCount', 2);
    }

    public function test_teacher_can_create_paper_save_bulk_marks_and_view_graphs(): void
    {
        $teacher = $this->createTeacher();

        $class = ClassRoom::create([
            'teacher_id' => $teacher->id,
            'name' => 'O/L Mathematics',
            'grade_level' => 'Grade 11',
            'monthly_fee' => 2000,
        ]);

        $student1 = $this->createStudent('ADM-2001', 'Amaya Fernando', 'female');
        $student2 = $this->createStudent('ADM-2002', 'Dineth Perera', 'male');

        $this->enrollStudent($class, $student1, 'MATH-001');
        $this->enrollStudent($class, $student2, 'MATH-002');

        // 1. Create Paper
        $createResponse = $this->actingAs($teacher)->post(route('teacher.papers.store'), [
            'class_id' => $class->id,
            'title' => 'Paper 01 - Algebra',
            'paper_date' => '2026-11-15',
            'max_marks' => 100,
            'notes' => 'First term evaluation',
        ]);

        $paper = Paper::first();
        $this->assertNotNull($paper);
        $createResponse->assertRedirect(route('teacher.papers.show', $paper));

        // 2. Save Bulk Marks (Student 1 = 84, Student 2 = Absent)
        $saveResponse = $this->actingAs($teacher)->post(route('teacher.papers.save-marks', $paper), [
            'entries' => [
                [
                    'student_id' => $student1->id,
                    'marks' => 84,
                    'is_absent' => 0,
                    'remarks' => 'Excellent work',
                ],
                [
                    'student_id' => $student2->id,
                    'marks' => null,
                    'is_absent' => 1,
                    'remarks' => 'Medical leave',
                ],
            ],
        ]);

        $saveResponse->assertRedirect(route('teacher.papers.show', $paper));

        $this->assertDatabaseHas('paper_marks', [
            'paper_id' => $paper->id,
            'student_id' => $student1->id,
            'marks' => 84.00,
            'is_absent' => false,
            'remarks' => 'Excellent work',
        ]);

        $this->assertDatabaseHas('paper_marks', [
            'paper_id' => $paper->id,
            'student_id' => $student2->id,
            'marks' => null,
            'is_absent' => true,
        ]);

        // 3. View Paper Show Page (Marks + Bar/Doughnut Graph)
        $showResponse = $this->actingAs($teacher)->get(route('teacher.papers.show', $paper));
        $showResponse->assertOk();
        $showResponse->assertSee('Paper 01 - Algebra');
        $showResponse->assertSee('Student Paper Marks Graph');
        $showResponse->assertSee('Amaya Fernando');
        $showResponse->assertViewHas('avgPercent', 84.0);
        $showResponse->assertViewHas('gradeDistribution', [
            'A' => 1,
            'B' => 0,
            'C' => 0,
            'S' => 0,
            'W' => 0,
            'AB' => 1,
        ]);

        // 4. View Individual Student Progress Graph
        $graphResponse = $this->actingAs($teacher)->get(route('teacher.papers.student-graph', [$class, $student1]));
        $graphResponse->assertOk();
        $graphResponse->assertSee('Student Paper Marks Progress Graph (%)');
        $graphResponse->assertSee('Amaya Fernando');
        $graphResponse->assertSee('Paper 01 - Algebra');
        $graphResponse->assertViewHas('overallAverage', 84.0);
        $graphResponse->assertViewHas('bestScore', 84.0);
    }

    public function test_teacher_cannot_access_another_teachers_paper(): void
    {
        $teacher1 = $this->createTeacher('t1@test.lk');
        $teacher2 = $this->createTeacher('t2@test.lk');

        $class = ClassRoom::create([
            'teacher_id' => $teacher1->id,
            'name' => 'Chemistry Revision',
            'grade_level' => 'Grade 13',
            'monthly_fee' => 3000,
        ]);

        $paper = Paper::create([
            'class_id' => $class->id,
            'teacher_id' => $teacher1->id,
            'title' => 'Organic Paper 01',
            'paper_date' => '2026-11-10',
            'max_marks' => 100,
        ]);

        $this->actingAs($teacher2)
            ->get(route('teacher.papers.show', $paper))
            ->assertForbidden();

        $this->actingAs($teacher2)
            ->delete(route('teacher.papers.destroy', $paper))
            ->assertForbidden();
    }

    public function test_teacher_can_delete_own_class_but_assistant_and_other_teachers_cannot(): void
    {
        $teacher1 = $this->createTeacher('owner@test.lk');
        $teacher2 = $this->createTeacher('other@test.lk');

        $assistant = User::create([
            'name' => 'Class Assistant',
            'email' => 'assistant@test.lk',
            'password' => Hash::make('password123'),
            'role' => 'assistant',
            'teacher_id' => $teacher1->id,
            'status' => 'active',
        ]);

        $class = ClassRoom::create([
            'teacher_id' => $teacher1->id,
            'name' => 'Biology Evening Batch',
            'grade_level' => 'Grade 12',
            'monthly_fee' => 2500,
        ]);

        $assistant->assignedClasses()->attach($class->id);

        // Assistant cannot delete class
        $this->actingAs($assistant)
            ->delete(route('teacher.classes.destroy', $class))
            ->assertForbidden();

        // Another teacher cannot delete class
        $this->actingAs($teacher2)
            ->delete(route('teacher.classes.destroy', $class))
            ->assertForbidden();

        $this->assertDatabaseHas('classes', ['id' => $class->id]);

        // Owning teacher can delete class
        $this->actingAs($teacher1)
            ->delete(route('teacher.classes.destroy', $class))
            ->assertRedirect(route('teacher.classes.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('classes', ['id' => $class->id]);
    }

    public function test_whatsapp_button_and_normalized_url_appear_when_student_pays_with_whatsapp_number(): void
    {
        $teacher = $this->createTeacher('wa-teacher@test.lk');

        $class = ClassRoom::create([
            'teacher_id' => $teacher->id,
            'name' => 'A/L ICT Batch',
            'grade_level' => 'Grade 13',
            'monthly_fee' => 3500,
        ]);

        $studentWithWa = Student::create([
            'admission_number' => 'ADM-WA-01',
            'full_name' => 'Kavindu Perera',
            'gender' => 'male',
            'contact_number' => '077 123 4567',
            'guardian_name' => 'Mr. Perera',
            'guardian_phone' => '077 123 4567',
        ]);

        $studentNoWa = Student::create([
            'admission_number' => 'ADM-WA-02',
            'full_name' => 'No Phone Student',
            'gender' => 'male',
            'contact_number' => 'N/A',
            'guardian_name' => 'Guardian',
            'guardian_phone' => 'N/A',
        ]);

        $this->enrollStudent($class, $studentWithWa, 'ICT-001');
        $this->enrollStudent($class, $studentNoWa, 'ICT-002');

        // 1. Collect fee for student with WhatsApp number
        $month = Carbon::now()->format('Y-m');
        $collectResponse = $this->actingAs($teacher)->post(route('teacher.fees.collect'), [
            'class_id' => $class->id,
            'student_id' => $studentWithWa->id,
            'payment_type' => 'monthly',
            'payment_month' => $month,
            'amount' => 3500,
            'payment_method' => 'cash',
        ]);

        $payment = Payment::where('student_id', $studentWithWa->id)->firstOrFail();
        $collectResponse->assertRedirect(route('teacher.fees.receipt', $payment));
        $collectResponse->assertSessionHas('whatsapp_payment_url');

        // Verify normalized Sri Lankan international format (94771234567)
        $waUrl = $payment->whatsappUrl();
        $this->assertNotNull($waUrl);
        $this->assertStringStartsWith('https://wa.me/94771234567?text=', $waUrl);

        // Verify Receipt page & Fee Ledger display WhatsApp button
        $this->actingAs($teacher)
            ->get(route('teacher.fees.receipt', $payment))
            ->assertOk()
            ->assertSee('Send WhatsApp Receipt')
            ->assertSee('https://wa.me/94771234567?text=', false);

        $this->actingAs($teacher)
            ->get(route('teacher.fees.index', ['class_id' => $class->id, 'month' => $month]))
            ->assertOk()
            ->assertSee('https://wa.me/94771234567?text=', false);

        // 2. Collect fee for student WITHOUT valid WhatsApp number
        $collectNoWaResponse = $this->actingAs($teacher)->post(route('teacher.fees.collect'), [
            'class_id' => $class->id,
            'student_id' => $studentNoWa->id,
            'payment_type' => 'monthly',
            'payment_month' => $month,
            'amount' => 3500,
            'payment_method' => 'cash',
        ]);

        $paymentNoWa = Payment::where('student_id', $studentNoWa->id)->firstOrFail();
        $collectNoWaResponse->assertSessionMissing('whatsapp_payment_url');
        $this->assertNull($paymentNoWa->whatsappUrl());

        $this->actingAs($teacher)
            ->get(route('teacher.fees.receipt', $paymentNoWa))
            ->assertOk()
            ->assertDontSee('Send WhatsApp Receipt')
            ->assertSee('No WhatsApp #');
    }

    public function test_sinhala_payment_message_and_courteous_reminders_for_last_month_and_third_week(): void
    {
        $teacher = $this->createTeacher('sinhala-rem@test.lk');

        $class = ClassRoom::create([
            'teacher_id' => $teacher->id,
            'name' => 'A/L Combined Maths',
            'grade_level' => 'Grade 13',
            'monthly_fee' => 4000,
        ]);

        $studentUnpaidLastMonth = $this->createStudent('ADM-REM-01', 'Chathura Silva', 'male');
        $studentPaidLastMonth = $this->createStudent('ADM-REM-02', 'Sanduni Perera', 'female');

        $enrollment1 = $this->enrollStudent($class, $studentUnpaidLastMonth, 'CM-001');
        $enrollment2 = $this->enrollStudent($class, $studentPaidLastMonth, 'CM-002');
        $enrollment1->forceFill(['created_at' => Carbon::create(2026, 11, 1, 9, 0, 0)])->save();
        $enrollment2->forceFill(['created_at' => Carbon::create(2026, 11, 1, 9, 0, 0)])->save();

        // Mark 2+ days attendance so both students qualify for fee reminders under the attendance rule
        foreach (['2026-11-05', '2026-11-12', '2026-12-04', '2026-12-11'] as $attDate) {
            Attendance::create([
                'class_id' => $class->id,
                'student_id' => $studentUnpaidLastMonth->id,
                'date' => $attDate,
                'check_in_time' => '08:00:00',
                'status' => 'present',
                'marked_by' => $teacher->id,
            ]);
        }
        foreach (['2026-11-05', '2026-11-12', '2026-12-04', '2026-12-11'] as $attDate) {
            Attendance::create([
                'class_id' => $class->id,
                'student_id' => $studentPaidLastMonth->id,
                'date' => $attDate,
                'check_in_time' => '08:00:00',
                'status' => 'present',
                'marked_by' => $teacher->id,
            ]);
        }

        // Test on the 18th of the month (3rd week+)
        Carbon::setTestNow(Carbon::create(2026, 12, 18, 10, 0, 0));

        try {
            // Sanduni paid last month (2026-11), but hasn't paid current month (2026-12) yet
            $lastMonthPayment = Payment::create([
                'class_id' => $class->id,
                'student_id' => $studentPaidLastMonth->id,
                'teacher_id' => $teacher->id,
                'collected_by' => $teacher->id,
                'payment_type' => 'monthly',
                'amount' => 4000,
                'payment_month' => '2026-11',
                'paid_date' => '2026-11-10',
                'receipt_no' => 'RCP-SIN-001',
                'payment_method' => 'cash',
            ]);

            // 1. Verify payment confirmation WhatsApp message is in Sinhala
            $paidMessage = $lastMonthPayment->whatsappMessage();
            $this->assertStringContainsString('පන්ති ගාස්තු ගෙවීමේ රිසිට්පත', $paidMessage);
            $this->assertStringContainsString('2026 නොවැම්බර්', $paidMessage);
            $this->assertStringContainsString('Sanduni Perera', $paidMessage);
            $this->assertStringContainsString('රු. 4,000.00', $paidMessage);

            // 2. Verify Fee Index shows courteous reminders for BOTH:
            //    - Chathura (unpaid last month AND 3rd week current month)
            //    - Sanduni (paid last month, unpaid 3rd week current month)
            $response = $this->actingAs($teacher)->get(route('teacher.fees.index', [
                'class_id' => $class->id,
                'month' => '2026-12',
            ]));

            $response->assertOk();
            $response->assertSee('Courteous Fee Reminders (Sinhala WhatsApp)');
            $response->assertSee('Chathura Silva');
            $response->assertSee('Sanduni Perera');
            $response->assertSee('Last Month (2026 නොවැම්බර්)');
            $response->assertSee('Current Month (2026 දෙසැම්බර්)');
            $response->assertViewHas('isThirdWeekOrLater', true);

            // 3. Verify Sanduni (paid last month, 2 days attended in Dec) and Chathura (unpaid both) have Sinhala reminders
            $queue = $response->viewData('reminderQueue');
            $this->assertCount(2, $queue);
            $this->assertStringContainsString('පන්ති ගාස්තු පිළිබඳ කාරුණික සිහිකැඳවීමයි', $queue->first()->reminder_message);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_due_months_endpoint_and_receipt_display_missing_months_with_attendance_links(): void
    {
        $teacher = $this->createTeacher('due-check@test.lk');

        $class = ClassRoom::create([
            'teacher_id' => $teacher->id,
            'name' => 'O/L Science',
            'grade_level' => 'Grade 11',
            'monthly_fee' => 2500,
        ]);

        $student = $this->createStudent('ADM-DUE-01', 'Ravindu Jayasinghe', 'male');
        $enrollment = $this->enrollStudent($class, $student, 'SCI-001');
        // Backdate enrollment to September 2026
        $enrollment->forceFill(['created_at' => Carbon::create(2026, 9, 2, 9, 0, 0)])->save();

        // Student attended 2 days in October 2026, 0 days in November 2026
        Attendance::create([
            'class_id' => $class->id,
            'student_id' => $student->id,
            'date' => '2026-10-05',
            'check_in_time' => '08:00:00',
            'status' => 'present',
            'marked_by' => $teacher->id,
        ]);
        Attendance::create([
            'class_id' => $class->id,
            'student_id' => $student->id,
            'date' => '2026-10-12',
            'check_in_time' => '08:05:00',
            'status' => 'late',
            'marked_by' => $teacher->id,
        ]);

        // Paid September 2026 and December 2026 (skipped Oct & Nov)
        Payment::create([
            'class_id' => $class->id,
            'student_id' => $student->id,
            'teacher_id' => $teacher->id,
            'collected_by' => $teacher->id,
            'payment_type' => 'monthly',
            'amount' => 2500,
            'payment_month' => '2026-09',
            'paid_date' => '2026-09-05',
            'receipt_no' => 'RCP-DUE-001',
            'payment_method' => 'cash',
        ]);

        $decPayment = Payment::create([
            'class_id' => $class->id,
            'student_id' => $student->id,
            'teacher_id' => $teacher->id,
            'collected_by' => $teacher->id,
            'payment_type' => 'monthly',
            'amount' => 2500,
            'payment_month' => '2026-12',
            'paid_date' => '2026-12-09',
            'receipt_no' => 'RCP-DUE-002',
            'payment_method' => 'cash',
        ]);

        // 1. Verify live JSON endpoint returns ONLY October (2 days) and skips November (0 days attended)
        $jsonResponse = $this->actingAs($teacher)->getJson(route('teacher.fees.due-months', [
            'class_id' => $class->id,
            'student_id' => $student->id,
            'month' => '2026-12',
        ]));

        $jsonResponse->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('total_due_amount', 2500)
            ->assertJsonPath('due_months.0.month', '2026-10')
            ->assertJsonPath('due_months.0.attended_days', 2);

        // 2. Verify Receipt page displays October missing month with View Attendance link (not 0-day November)
        $receiptResponse = $this->actingAs($teacher)->get(route('teacher.fees.receipt', $decPayment));
        $receiptResponse->assertOk()
            ->assertSee('Missing Previous Payments Detected (1 Due Month)')
            ->assertSee('October 2026')
            ->assertSee('Attended 2 day(s)')
            ->assertDontSee('November 2026')
            ->assertSee('View Attendance')
            ->assertSee(route('teacher.classes.students.attendance', [$class, $student, 'month' => '2026-10']), false);
    }

    public function test_new_teacher_student_registration_numbers_and_class_uids_start_from_0001(): void
    {
        // Existing teacher already has students in the portal
        $existingTeacher = $this->createTeacher('existing-t@test.lk');
        $existingClass = ClassRoom::create([
            'teacher_id' => $existingTeacher->id,
            'name' => 'Existing Physics',
            'grade_level' => 'Grade 13',
            'monthly_fee' => 3000,
        ]);

        for ($i = 1; $i <= 5; $i++) {
            $s = $this->createStudent('ADM-9000'.$i, 'Existing Student '.$i);
            $this->enrollStudent($existingClass, $s, 'CLS-'.$existingClass->id.'-STD-000'.$i);
        }

        // Brand new Teacher Saman registers and creates 2 classes
        $saman = $this->createTeacher('saman@test.lk');
        $samanClass1 = ClassRoom::create([
            'teacher_id' => $saman->id,
            'name' => 'Saman O/L Maths',
            'grade_level' => 'Grade 11',
            'monthly_fee' => 2000,
        ]);
        $samanClass2 = ClassRoom::create([
            'teacher_id' => $saman->id,
            'name' => 'Saman A/L Maths',
            'grade_level' => 'Grade 12',
            'monthly_fee' => 3000,
        ]);

        // Saman manually adds Student 1 in Class 1
        $this->actingAs($saman)->post(route('teacher.classes.students.manual', $samanClass1), [
            'mode' => 'new',
            'full_name' => 'Saman Student One',
            'gender' => 'male',
            'contact_number' => '0775000001',
            'guardian_name' => 'Parent One',
            'guardian_phone' => '0775000011',
        ])->assertRedirect();

        // Student 2 self-registers via public join link in Saman's Class 2
        $this->post(route('public.join.process', $samanClass2->registration_token), [
            'full_name' => 'Saman Student Two',
            'gender' => 'female',
            'contact_number' => '0775000002',
            'guardian_name' => 'Parent Two',
            'guardian_phone' => '0775000022',
        ])->assertRedirect();

        $s1 = Student::where('full_name', 'Saman Student One')->firstOrFail();
        $s2 = Student::where('full_name', 'Saman Student Two')->firstOrFail();

        // Teacher Saman's student admission numbers start at 0001, 0002 (NOT 0006!)
        $this->assertEquals('T'.$saman->id.'-0001', $s1->admission_number);
        $this->assertEquals('T'.$saman->id.'-0002', $s2->admission_number);

        // Each class's student_class_uid ALSO starts at 0001!
        $e1 = ClassStudent::where('class_id', $samanClass1->id)->where('student_id', $s1->id)->firstOrFail();
        $e2 = ClassStudent::where('class_id', $samanClass2->id)->where('student_id', $s2->id)->firstOrFail();

        $this->assertEquals('CLS-'.$samanClass1->id.'-STD-0001', $e1->student_class_uid);
        $this->assertEquals('CLS-'.$samanClass2->id.'-STD-0001', $e2->student_class_uid);
    }
}
