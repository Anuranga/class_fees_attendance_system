<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\SchoolSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_principal_cannot_modify_or_delete_other_schools_users_or_super_admin(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@edutrack.test',
            'password' => Hash::make('secret123'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $schoolA = SchoolSetting::create(['name' => 'School A', 'registration_token' => 'tok-a']);
        $schoolB = SchoolSetting::create(['name' => 'School B', 'registration_token' => 'tok-b']);

        $principalA = User::create([
            'name' => 'Principal A',
            'email' => 'pa@schoola.lk',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
            'school_setting_id' => $schoolA->id,
        ]);

        $teacherB = User::create([
            'name' => 'Teacher B',
            'email' => 'tb@schoolb.lk',
            'password' => Hash::make('secret123'),
            'role' => 'teacher',
            'status' => 'active',
            'school_setting_id' => $schoolB->id,
        ]);

        // Cross-tenant attempts must return 403
        $this->actingAs($principalA)
            ->post(route('admin.users.status', $teacherB), ['status' => 'blocked'])
            ->assertForbidden();

        $this->actingAs($principalA)
            ->delete(route('admin.users.destroy', $teacherB))
            ->assertForbidden();

        $this->actingAs($principalA)
            ->post(route('admin.teachers.permissions', $teacherB), ['can_collect_fees' => 0])
            ->assertForbidden();

        // Attempting to block or delete Super Admin must return 403
        $this->actingAs($principalA)
            ->post(route('admin.users.status', $superAdmin), ['status' => 'blocked'])
            ->assertForbidden();

        $this->actingAs($principalA)
            ->delete(route('admin.users.destroy', $superAdmin))
            ->assertForbidden();

        $this->assertDatabaseHas('users', ['id' => $teacherB->id, 'status' => 'active']);
        $this->assertDatabaseHas('users', ['id' => $superAdmin->id, 'status' => 'active']);
    }

    public function test_principal_cannot_access_or_modify_another_schools_admission_application(): void
    {
        $schoolA = SchoolSetting::create(['name' => 'School A', 'registration_token' => 'tok-app-a']);
        $schoolB = SchoolSetting::create(['name' => 'School B', 'registration_token' => 'tok-app-b']);

        $principalA = User::create([
            'name' => 'Principal A',
            'email' => 'pa-app@schoola.lk',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'status' => 'active',
            'school_setting_id' => $schoolA->id,
        ]);

        $appB = Application::create([
            'school_setting_id' => $schoolB->id,
            'application_number' => 'APP-2026-9999',
            'child_full_name' => 'Private Child B',
            'date_of_birth' => '2022-05-10',
            'gender' => 'female',
            'whatsapp_number' => '0771234567',
            'home_address' => '123 Main Street, Colombo',
            'status' => 'pending',
        ]);

        $this->actingAs($principalA)
            ->get(route('admin.applications.show', $appB))
            ->assertForbidden();

        $this->actingAs($principalA)
            ->post(route('admin.applications.status', $appB), ['status' => 'rejected'])
            ->assertForbidden();
    }

    public function test_super_admin_cannot_block_or_delete_super_admin_accounts(): void
    {
        $superAdmin = User::create([
            'name' => 'Super Admin',
            'email' => 'superadmin@edutrack.test',
            'password' => Hash::make('secret123'),
            'role' => 'super_admin',
            'status' => 'active',
        ]);

        $this->actingAs($superAdmin)
            ->post(route('super_admin.principals.block', $superAdmin))
            ->assertForbidden();

        $this->actingAs($superAdmin)
            ->delete(route('super_admin.principals.destroy', $superAdmin))
            ->assertForbidden();
    }

    public function test_student_photo_route_blocks_path_traversal(): void
    {
        $this->get('/storage/students/..secret.jpg')
            ->assertNotFound();

        $this->assertContains($this->get('/storage/students/..%2F..%2F.env')->getStatusCode(), [403, 404]);
        $this->assertContains($this->get('/storage/students/../../.env')->getStatusCode(), [403, 404]);
    }
}
