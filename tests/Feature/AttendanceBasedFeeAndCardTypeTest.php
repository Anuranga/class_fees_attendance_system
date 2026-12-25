<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\ClassRoom;
use App\Models\ClassStudent;
use App\Models\Payment;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttendanceBasedFeeAndCardTypeTest extends TestCase
{
    use RefreshDatabase;

    private User $teacher;

    private ClassRoom $classRoom;

    protected function setUp(): void
    {
        parent::setUp();

        $this->teacher = User::factory()->create([
            'role' => 'teacher',
            'status' => 'active',
        ]);

        $this->classRoom = ClassRoom::create([
            'teacher_id' => $this->teacher->id,
            'name' => 'Grade 6 Maths',
            'grade_level' => 'Grade 6',
            'fee_type' => 'monthly',
            'monthly_fee' => 2000.00,
            'registration_token' => 'test-token-123456',
            'is_registration_open' => true,
        ]);
    }

    private function enrollStudent(string $name, string $feeCardType = 'full', ?Carbon $enrolledAt = null): array
    {
        $student = Student::create([
            'admission_number' => Student::generateAdmissionNumber($this->teacher->id),
            'full_name' => $name,
            'gender' => 'male',
            'contact_number' => '0771234567',
            'guardian_name' => 'Parent Name',
            'guardian_phone' => '0771234567',
        ]);

        $enrollment = ClassStudent::create([
            'class_id' => $this->classRoom->id,
            'student_id' => $student->id,
            'student_class_uid' => ClassStudent::generateUid($this->classRoom->id, $student->id),
            'qr_token' => ClassStudent::generateQrToken(),
            'joined_via' => 'manual',
            'status' => 'active',
            'fee_card_type' => $feeCardType,
        ]);

        if ($enrolledAt) {
            $enrollment->forceFill(['created_at' => $enrolledAt, 'updated_at' => $enrolledAt])->save();
        }

        return [$student, $enrollment];
    }

    private function markAttendanceDays(Student $student, string $yearMonth, int $days): void
    {
        $start = Carbon::createFromFormat('Y-m', $yearMonth)->startOfMonth();
        for ($i = 0; $i < $days; $i++) {
            Attendance::create([
                'class_id' => $this->classRoom->id,
                'student_id' => $student->id,
                'date' => $start->copy()->addDays($i * 2)->toDateString(),
                'check_in_time' => '08:30:00',
                'status' => 'present',
                'marked_by' => $this->teacher->id,
            ]);
        }
    }

    public function test_newly_registered_student_with_less_than_two_days_is_not_flagged_for_reminders(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 19, 10, 0, 0));

        [$newZeroDays] = $this->enrollStudent('Pinidu Nangi', 'full', Carbon::create(2026, 12, 18));
        [$newOneDay] = $this->enrollStudent('Senadi OneDay', 'full', Carbon::create(2026, 12, 10));
        $this->markAttendanceDays($newOneDay, '2026-12', 1);

        $response = $this->actingAs($this->teacher)->get(route('teacher.fees.index', ['month' => '2026-12']));
        $response->assertStatus(200);

        $reminderQueue = $response->viewData('reminderQueue');
        $this->assertCount(0, $reminderQueue);
        $this->assertEquals(0, $response->viewData('pendingCount'));

        Carbon::setTestNow();
    }

    public function test_student_with_two_or_more_days_attended_after_registration_is_flagged_only_for_eligible_months(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 19, 10, 0, 0));

        // Registered in Dec 2026, attended 2 days in Dec -> should ONLY be flagged for Dec (NOT Nov!)
        [$decStudent] = $this->enrollStudent('Kavindu Dec', 'full', Carbon::create(2026, 12, 1));
        $this->markAttendanceDays($decStudent, '2026-12', 2);

        // Registered in Nov 2026, attended 3 days in Nov and 4 days in Dec -> flagged for BOTH Nov and Dec
        [$novStudent] = $this->enrollStudent('Nethmi Nov', 'full', Carbon::create(2026, 11, 2));
        $this->markAttendanceDays($novStudent, '2026-11', 3);
        $this->markAttendanceDays($novStudent, '2026-12', 4);

        // Registered in Nov 2026, attended only 1 day in Nov and 0 in Dec -> NOT flagged at all
        [$lowAttStudent] = $this->enrollStudent('Sahan LowAtt', 'full', Carbon::create(2026, 11, 2));
        $this->markAttendanceDays($lowAttStudent, '2026-11', 1);

        $response = $this->actingAs($this->teacher)->get(route('teacher.fees.index', ['month' => '2026-12']));
        $response->assertStatus(200);

        $queue = $response->viewData('reminderQueue')->keyBy(fn ($i) => $i->student->id);

        $this->assertCount(2, $queue);
        $this->assertFalse($queue->has($lowAttStudent->id));

        // Kavindu: only Dec, not Nov
        $this->assertFalse($queue[$decStudent->id]->last_month_unpaid);
        $this->assertTrue($queue[$decStudent->id]->current_month_third_week_unpaid);
        $this->assertEquals(2000.00, $queue[$decStudent->id]->amount_due);

        // Nethmi: both Nov and Dec
        $this->assertTrue($queue[$novStudent->id]->last_month_unpaid);
        $this->assertTrue($queue[$novStudent->id]->current_month_third_week_unpaid);
        $this->assertEquals(4000.00, $queue[$novStudent->id]->amount_due);

        // Missing months check for Nethmi before Dec should include Nov (3 days), NOT lowAttStudent (1 day)
        $nethmiMissing = Payment::missingMonthsWithAttendance($this->classRoom->id, $novStudent->id, '2026-12');
        $this->assertCount(1, $nethmiMissing);
        $this->assertEquals('2026-11', $nethmiMissing[0]['month']);
        $this->assertEquals(3, $nethmiMissing[0]['attended_days']);

        $lowAttMissing = Payment::missingMonthsWithAttendance($this->classRoom->id, $lowAttStudent->id, '2026-12');
        $this->assertCount(0, $lowAttMissing);

        Carbon::setTestNow();
    }

    public function test_free_card_and_half_card_students_calculate_fees_and_reminders_correctly(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 19, 10, 0, 0));

        [$freeStudent] = $this->enrollStudent('Free Card Student', 'free', Carbon::create(2026, 11, 1));
        $this->markAttendanceDays($freeStudent, '2026-11', 4);
        $this->markAttendanceDays($freeStudent, '2026-12', 4);

        [$halfStudent] = $this->enrollStudent('Half Card Student', 'half', Carbon::create(2026, 12, 1));
        $this->markAttendanceDays($halfStudent, '2026-12', 4);

        $response = $this->actingAs($this->teacher)->get(route('teacher.fees.index', ['month' => '2026-12']));
        $response->assertStatus(200);

        $queue = $response->viewData('reminderQueue');
        $this->assertCount(1, $queue);
        $this->assertEquals($halfStudent->id, $queue->first()->student->id);
        $this->assertEquals(1000.00, $queue->first()->amount_due);
        $this->assertStringContainsString('1,000.00', $queue->first()->reminder_message);

        // Free card has zero missing months
        $this->assertCount(0, Payment::missingMonthsWithAttendance($this->classRoom->id, $freeStudent->id, '2026-12'));

        // Due months AJAX returns 50% effective fee for Half Card student
        $ajax = $this->actingAs($this->teacher)->getJson(route('teacher.fees.due-months', [
            'class_id' => $this->classRoom->id,
            'student_id' => $halfStudent->id,
            'month' => '2026-12',
        ]));
        $ajax->assertOk()
            ->assertJson([
                'monthly_fee' => 1000.00,
                'fee_card_type' => 'half',
            ]);

        Carbon::setTestNow();
    }

    public function test_teacher_can_edit_student_details_and_fee_card_type_and_other_teachers_are_blocked(): void
    {
        Storage::fake('public');
        [$student, $enrollment] = $this->enrollStudent('Old Name', 'full');

        // Tiny valid 1x1 PNG encoded as base64 data URI
        $tinyPngBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

        $response = $this->actingAs($this->teacher)->put(
            route('teacher.classes.students.update', [$this->classRoom, $student]),
            [
                'full_name' => 'Updated Name',
                'gender' => 'female',
                'admission_number' => $student->admission_number,
                'contact_number' => '0719998888',
                'guardian_name' => 'Updated Parent',
                'guardian_phone' => '0719998888',
                'fee_card_type' => 'half',
                'photo_base64' => $tinyPngBase64,
            ]
        );

        $response->assertRedirect();
        $student->refresh();
        $enrollment->refresh();

        $this->assertEquals('Updated Name', $student->full_name);
        $this->assertEquals('female', $student->gender);
        $this->assertEquals('0719998888', $student->contact_number);
        $this->assertEquals('half', $enrollment->fee_card_type);
        $this->assertNotNull($student->photo_path);
        Storage::disk('public')->assertExists($student->photo_path);

        // Another teacher cannot edit this student
        $otherTeacher = User::factory()->create(['role' => 'teacher', 'status' => 'active']);
        $this->actingAs($otherTeacher)
            ->put(route('teacher.classes.students.update', [$this->classRoom, $student]), [
                'full_name' => 'Hacked',
                'gender' => 'male',
                'admission_number' => $student->admission_number,
                'contact_number' => '0770000000',
                'guardian_name' => 'Hacker',
                'guardian_phone' => '0770000000',
                'fee_card_type' => 'free',
            ])
            ->assertForbidden();
    }

    public function test_teacher_can_revert_wrong_monthly_payment_from_receipt_or_ledger(): void
    {
        [$student] = $this->enrollStudent('Wrong Pay Student', 'full');

        $payment = Payment::create([
            'class_id' => $this->classRoom->id,
            'student_id' => $student->id,
            'teacher_id' => $this->teacher->id,
            'collected_by' => $this->teacher->id,
            'payment_type' => 'monthly',
            'amount' => 2000.00,
            'payment_month' => '2026-12',
            'paid_date' => '2026-12-19',
            'receipt_no' => 'RCP-REV-001',
            'payment_method' => 'cash',
        ]);

        // Another teacher cannot revert this payment
        $otherTeacher = User::factory()->create(['role' => 'teacher', 'status' => 'active']);
        $this->actingAs($otherTeacher)
            ->delete(route('teacher.fees.destroy', $payment))
            ->assertForbidden();

        // Owner teacher reverts from receipt page -> redirects cleanly to fee ledger for that class & month
        $response = $this->actingAs($this->teacher)->delete(route('teacher.fees.destroy', $payment), [
            'redirect_to' => 'fees_index',
        ]);

        $response->assertRedirect(route('teacher.fees.index', [
            'class_id' => $this->classRoom->id,
            'month' => '2026-12',
        ]));

        $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
    }

    public function test_teacher_can_add_institute_to_class_and_customize_profile_photo_brand_and_theme_color(): void
    {
        Storage::fake('public');

        // 1. Create a class with an institute name
        $createRes = $this->actingAs($this->teacher)->post(route('teacher.classes.store'), [
            'name' => 'A/L Physics 2027',
            'grade_level' => 'Grade 12',
            'institute_name' => 'Sipsara Institute, Gampaha',
            'fee_type' => 'monthly',
            'monthly_fee' => 3500,
            'is_registration_open' => true,
        ]);
        $createRes->assertRedirect();

        $createdClass = ClassRoom::where('name', 'A/L Physics 2027')->firstOrFail();
        $this->assertEquals('Sipsara Institute, Gampaha', $createdClass->institute_name);

        // 2. Customize teacher profile photo, brand name, and theme color
        $tinyPngBase64 = 'data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==';

        $profileRes = $this->actingAs($this->teacher)->put(route('profile.update'), [
            'name' => 'Mr. Nimal Perera',
            'brand_name' => 'Nimal Physics Academy',
            'theme_color' => 'emerald',
            'photo_base64' => $tinyPngBase64,
        ]);
        $profileRes->assertRedirect();

        $this->teacher->refresh();
        $this->assertEquals('Mr. Nimal Perera', $this->teacher->name);
        $this->assertEquals('Nimal Physics Academy', $this->teacher->brand_name);
        $this->assertEquals('emerald', $this->teacher->theme_color);
        $this->assertNotNull($this->teacher->profile_photo_path);
        Storage::disk('public')->assertExists($this->teacher->profile_photo_path);

        // 3. Class page shows institute name, custom brand name, emerald primary color, and no hardcoded EduTrack
        $classPage = $this->actingAs($this->teacher)->get(route('teacher.classes.show', $createdClass));
        $classPage->assertOk()
            ->assertSee('Sipsara Institute, Gampaha')
            ->assertSee('Nimal Physics Academy')
            ->assertSee('#059669', false);
    }

    public function test_sinhala_whatsapp_messages_use_sisuwiya_for_female_and_sisuwa_for_male_including_absent_followup(): void
    {
        $femaleStudent = Student::create([
            'admission_number' => Student::generateAdmissionNumber($this->teacher->id),
            'full_name' => 'Senadi Dewanmini',
            'gender' => 'female',
            'contact_number' => '0771112233',
            'guardian_name' => 'Mother',
            'guardian_phone' => '0771112233',
        ]);

        $maleStudent = Student::create([
            'admission_number' => Student::generateAdmissionNumber($this->teacher->id),
            'full_name' => 'Kavindu Perera',
            'gender' => 'male',
            'contact_number' => '0774445566',
            'guardian_name' => 'Father',
            'guardian_phone' => '0774445566',
        ]);

        $femalePayment = Payment::create([
            'class_id' => $this->classRoom->id,
            'student_id' => $femaleStudent->id,
            'teacher_id' => $this->teacher->id,
            'collected_by' => $this->teacher->id,
            'payment_type' => 'monthly',
            'amount' => 2000,
            'payment_month' => '2026-12',
            'paid_date' => '2026-12-25',
            'receipt_no' => 'RCP-FEM-01',
            'payment_method' => 'cash',
        ]);

        $malePayment = Payment::create([
            'class_id' => $this->classRoom->id,
            'student_id' => $maleStudent->id,
            'teacher_id' => $this->teacher->id,
            'collected_by' => $this->teacher->id,
            'payment_type' => 'monthly',
            'amount' => 2000,
            'payment_month' => '2026-12',
            'paid_date' => '2026-12-25',
            'receipt_no' => 'RCP-MAL-01',
            'payment_method' => 'cash',
        ]);

        // Female payment receipt & courteous reminder -> සිසුවියගේ / ශිෂ්‍යාව වෙත
        $femaleMsg = $femalePayment->whatsappMessage();
        $this->assertStringContainsString('සිසුවියගේ', $femaleMsg);
        $this->assertStringContainsString('ශිෂ්‍යාව වෙත', $femaleMsg);
        $this->assertStringNotContainsString('සිසුවාගේ', $femaleMsg);

        $femaleReminder = Payment::courteousReminderMessage($femaleStudent, $this->classRoom, ['2026-12'], false, true);
        $this->assertStringContainsString('සිසුවියගේ', $femaleReminder);
        $this->assertStringContainsString('ශිෂ්‍යාව වෙත', $femaleReminder);

        // Male payment receipt -> සිසුවාගේ / ශිෂ්‍යයා වෙත
        $maleMsg = $malePayment->whatsappMessage();
        $this->assertStringContainsString('සිසුවාගේ', $maleMsg);
        $this->assertStringContainsString('ශිෂ්‍යයා වෙත', $maleMsg);

        // Absent follow-up message -> gender-aware + encouraging next class participation + valid wa.me URL
        $femaleAbsentMsg = $femaleStudent->absentFollowUpMessage($this->classRoom, '2026-12-25');
        $this->assertStringContainsString('සිසුවිය', $femaleAbsentMsg);
        $this->assertStringContainsString('ඉදිරි පන්ති දිනයේදී', $femaleAbsentMsg);
        $this->assertStringStartsWith('https://wa.me/94771112233?text=', (string) $femaleStudent->absentFollowUpWhatsappUrl($this->classRoom, '2026-12-25'));

        $maleAbsentMsg = $maleStudent->absentFollowUpMessage($this->classRoom, '2026-12-25');
        $this->assertStringContainsString('සිසුවා', $maleAbsentMsg);
    }
}
