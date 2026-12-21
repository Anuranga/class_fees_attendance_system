<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicRegistrationController;
use App\Http\Controllers\Teacher\AssistantController as TeacherAssistantController;
use App\Http\Controllers\Teacher\AttendanceController as TeacherAttendanceController;
use App\Http\Controllers\Teacher\ClassController as TeacherClassController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Teacher\FeeController as TeacherFeeController;
use App\Http\Controllers\Teacher\PaperController as TeacherPaperController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Public Self-Registration & ID Pass
Route::get('/join/{registration_token}', [PublicRegistrationController::class, 'showJoinForm'])->name('public.join');
Route::post('/join/{registration_token}', [PublicRegistrationController::class, 'processJoin'])->name('public.join.process');
Route::get('/student/pass/{qr_token}', [PublicRegistrationController::class, 'showStudentPass'])->name('public.pass');
Route::get('/student/lookup', [PublicRegistrationController::class, 'lookup'])->name('public.lookup');

// Direct / Fallback route for uploaded student photos (ensures images always display even if server symlink is missing)
Route::get('/storage/students/{filename}', function (string $filename) {
    $safe = basename($filename);
    $path = 'students/'.$safe;
    if (Storage::disk('public')->exists($path)) {
        return Storage::disk('public')->response($path);
    }

    abort(404);
})->where('filename', '[A-Za-z0-9._-]+')->name('storage.students');

Route::get('/storage/profiles/{filename}', function (string $filename) {
    $safe = basename($filename);
    $path = 'profiles/'.$safe;
    if (Storage::disk('public')->exists($path)) {
        return Storage::disk('public')->response($path);
    }

    abort(404);
})->where('filename', '[A-Za-z0-9._-]+')->name('storage.profiles');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

/*
|--------------------------------------------------------------------------
| Teacher & Assistant Isolated Workspace Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:teacher'])->prefix('teacher')->name('teacher.')->group(function () {
    Route::get('/dashboard', [TeacherDashboardController::class, 'index'])->name('dashboard');

    // Classes Management
    Route::get('/classes', [TeacherClassController::class, 'index'])->name('classes.index');
    Route::post('/classes', [TeacherClassController::class, 'store'])->name('classes.store');
    Route::get('/classes/{class}', [TeacherClassController::class, 'show'])->name('classes.show');
    Route::put('/classes/{class}', [TeacherClassController::class, 'update'])->name('classes.update');
    Route::delete('/classes/{class}', [TeacherClassController::class, 'destroy'])->name('classes.destroy');
    Route::post('/classes/{class}/toggle-registration', [TeacherClassController::class, 'toggleRegistration'])->name('classes.toggle-registration');
    Route::post('/classes/{class}/students/manual', [TeacherClassController::class, 'enrollStudentManual'])->name('classes.students.manual');
    Route::put('/classes/{class}/students/{student}', [TeacherClassController::class, 'updateStudent'])->name('classes.students.update');
    Route::delete('/classes/{class}/students/{student}', [TeacherClassController::class, 'removeStudent'])->name('classes.students.remove');
    Route::get('/classes/{class}/students/{student}/attendance', [TeacherClassController::class, 'studentAttendance'])->name('classes.students.attendance');

    // Attendance, QR Scanner & Tute Tracking
    Route::get('/classes/{class}/attendance', [TeacherAttendanceController::class, 'show'])->name('attendance.show');
    Route::post('/classes/{class}/attendance/scan', [TeacherAttendanceController::class, 'scan'])->name('attendance.scan');
    Route::post('/classes/{class}/attendance/manual', [TeacherAttendanceController::class, 'manualMark'])->name('attendance.manual');
    Route::post('/classes/{class}/attendance/mark-with-fee', [TeacherAttendanceController::class, 'markWithFee'])->name('attendance.mark-with-fee');
    Route::post('/classes/{class}/attendance/{attendance}/toggle-tute', [TeacherAttendanceController::class, 'toggleTute'])->name('attendance.toggle-tute');

    // Daily Attendance & Cash Collection Ledger Sheet
    Route::get('/daily-sheet', [TeacherAttendanceController::class, 'dailySheet'])->name('daily.sheet');

    // Paper Marks & Student Performance Graphs
    Route::get('/papers', [TeacherPaperController::class, 'index'])->name('papers.index');
    Route::post('/papers', [TeacherPaperController::class, 'store'])->name('papers.store');
    Route::get('/papers/{paper}', [TeacherPaperController::class, 'show'])->name('papers.show');
    Route::post('/papers/{paper}/marks', [TeacherPaperController::class, 'saveMarks'])->name('papers.save-marks');
    Route::delete('/papers/{paper}', [TeacherPaperController::class, 'destroy'])->name('papers.destroy');
    Route::get('/classes/{class}/students/{student}/results', [TeacherPaperController::class, 'studentGraph'])->name('papers.student-graph');

    // Fee Management & Cash Collections
    Route::get('/fees', [TeacherFeeController::class, 'index'])->name('fees.index');
    Route::get('/fees/due-months', [TeacherFeeController::class, 'dueMonths'])->name('fees.due-months');
    Route::post('/fees/collect', [TeacherFeeController::class, 'collect'])->name('fees.collect');
    Route::get('/fees/receipt/{payment}', [TeacherFeeController::class, 'receipt'])->name('fees.receipt');
    Route::delete('/fees/{payment}', [TeacherFeeController::class, 'destroy'])->name('fees.destroy');

    // Teaching Assistants Management
    Route::get('/assistants', [TeacherAssistantController::class, 'index'])->name('assistants.index');
    Route::post('/assistants', [TeacherAssistantController::class, 'store'])->name('assistants.store');
    Route::put('/assistants/{assistant}/classes', [TeacherAssistantController::class, 'updateClasses'])->name('assistants.update-classes');
    Route::post('/assistants/{assistant}/toggle-status', [TeacherAssistantController::class, 'toggleStatus'])->name('assistants.toggle-status');
    Route::delete('/assistants/{assistant}', [TeacherAssistantController::class, 'destroy'])->name('assistants.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Global Oversight Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/teachers', [AdminDashboardController::class, 'teachers'])->name('teachers.index');
    Route::post('/teachers', [AdminDashboardController::class, 'storeTeacher'])->name('teachers.store');
    Route::post('/users/{user}/status', [AdminDashboardController::class, 'updateUserStatus'])->name('users.status');
    Route::post('/users/{user}/approve', [AdminDashboardController::class, 'approveUser'])->name('users.approve');
    Route::delete('/users/{user}', [AdminDashboardController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/payments', [AdminDashboardController::class, 'payments'])->name('payments.index');
    Route::get('/students', [AdminDashboardController::class, 'students'])->name('students.index');
});
