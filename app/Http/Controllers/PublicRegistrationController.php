<?php

namespace App\Http\Controllers;

use App\Models\ClassRoom;
use App\Models\ClassStudent;
use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PublicRegistrationController extends Controller
{
    /**
     * Show the public self-registration form for a class.
     */
    public function showJoinForm(string $registration_token): View
    {
        $classRoom = ClassRoom::with('teacher')->where('registration_token', $registration_token)->firstOrFail();

        return view('public.join', compact('classRoom'));
    }

    /**
     * Handle student self-registration and enrollment.
     */
    public function processJoin(Request $request, string $registration_token): RedirectResponse
    {
        $classRoom = ClassRoom::where('registration_token', $registration_token)->firstOrFail();

        if (! $classRoom->is_registration_open) {
            return back()->with('error', 'Registration for this class is currently closed by the instructor.');
        }

        $hasBase64Photo = $request->filled('photo_base64') && str_starts_with((string) $request->input('photo_base64'), 'data:image/');

        $validated = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'gender' => ['nullable', 'string', 'in:male,female'],
            'photo' => $hasBase64Photo ? ['nullable'] : ['nullable', 'image', 'mimes:jpeg,png,jpg,webp,gif,heic,heif,avif', 'max:10240'],
            'photo_base64' => ['nullable', 'string'],
            'contact_number' => ['required', 'string', 'max:30'],
            'guardian_name' => ['required', 'string', 'max:255'],
            'guardian_phone' => ['required', 'string', 'max:30'],
            'admission_number' => ['nullable', 'string', 'max:50'],
        ]);

        $photoPath = null;
        if ($hasBase64Photo) {
            $base64Data = (string) $request->input('photo_base64');
            if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $type)) {
                $data = substr($base64Data, strpos($base64Data, ',') + 1);
                $decoded = base64_decode($data);
                if ($decoded !== false) {
                    $extension = strtolower($type[1]) === 'png' ? 'png' : 'jpg';
                    $filename = 'students/'.Str::random(40).'.'.$extension;
                    Storage::disk('public')->put($filename, $decoded);
                    $photoPath = $filename;
                }
            }
        } elseif ($request->hasFile('photo') && $request->file('photo')->isValid()) {
            $photoPath = $request->file('photo')->store('students', 'public');
        } elseif ($request->hasFile('photo') && ! $request->file('photo')->isValid()) {
            return back()->withInput()->withErrors(['photo' => 'Photo upload failed: '.$request->file('photo')->getErrorMessage()]);
        }

        $gender = $validated['gender'] ?? 'male';

        // Clean phone numbers for better matching
        $contactNumber = trim($validated['contact_number']);
        $admissionNumber = ! empty($validated['admission_number']) ? trim($validated['admission_number']) : null;

        // Check if student exists by admission number OR contact number
        $student = null;
        if ($admissionNumber) {
            $student = Student::where('admission_number', $admissionNumber)->first();
        }

        if (! $student) {
            $student = Student::where('contact_number', $contactNumber)->first();
        }

        if (! $student) {
            // Create new student (registration number starts at 0001 per teacher)
            $student = Student::create([
                'admission_number' => $admissionNumber ?: Student::generateAdmissionNumber($classRoom->teacher_id),
                'full_name' => $validated['full_name'],
                'gender' => $gender,
                'photo_path' => $photoPath,
                'contact_number' => $contactNumber,
                'guardian_name' => $validated['guardian_name'],
                'guardian_phone' => trim($validated['guardian_phone']),
            ]);
        } else {
            // Update details if provided
            $updateData = [
                'full_name' => $validated['full_name'],
                'guardian_name' => $validated['guardian_name'],
                'guardian_phone' => trim($validated['guardian_phone']),
            ];
            if (! empty($validated['gender'])) {
                $updateData['gender'] = $validated['gender'];
            }
            if ($photoPath) {
                $updateData['photo_path'] = $photoPath;
            }
            $student->update($updateData);
        }

        // Check if already enrolled in this specific class
        $enrollment = ClassStudent::where('class_id', $classRoom->id)
            ->where('student_id', $student->id)
            ->first();

        if ($enrollment) {
            return redirect()->route('public.pass', $enrollment->qr_token)
                ->with('info', "You are already enrolled in {$classRoom->name}! Here is your existing ID Pass.");
        }

        // Create new enrollment
        $uid = ClassStudent::generateUid($classRoom->id, $student->id);
        $qrToken = ClassStudent::generateQrToken();

        $enrollment = ClassStudent::create([
            'class_id' => $classRoom->id,
            'student_id' => $student->id,
            'student_class_uid' => $uid,
            'qr_token' => $qrToken,
            'joined_via' => 'link',
            'status' => 'active',
        ]);

        return redirect()->route('public.pass', $qrToken)
            ->with('success', "Registration successful! Welcome to {$classRoom->name}. Please download or print your official ID Pass.");
    }

    /**
     * Display printable / downloadable Student ID Pass.
     */
    public function showStudentPass(string $qr_token): View
    {
        $enrollment = ClassStudent::with(['classRoom.teacher', 'student'])
            ->where('qr_token', $qr_token)
            ->firstOrFail();

        // Render QR Code as SVG string
        $qrCodeSvg = QrCode::size(200)
            ->style('square')
            ->margin(0)
            ->generate($enrollment->qr_token);

        return view('public.pass', [
            'enrollment' => $enrollment,
            'classRoom' => $enrollment->classRoom,
            'student' => $enrollment->student,
            'teacher' => $enrollment->classRoom->teacher,
            'qrCodeSvg' => $qrCodeSvg,
        ]);
    }

    /**
     * Public Student lookup for finding and re-printing passes.
     */
    public function lookup(Request $request): View
    {
        $query = $request->query('query');
        $enrollments = collect();

        if ($query) {
            $studentIds = Student::where('admission_number', 'like', "%{$query}%")
                ->orWhere('contact_number', 'like', "%{$query}%")
                ->orWhere('full_name', 'like', "%{$query}%")
                ->pluck('id');

            $enrollments = ClassStudent::with(['classRoom.teacher', 'student'])
                ->whereIn('student_id', $studentIds)
                ->get();
        }

        return view('public.lookup', compact('enrollments', 'query'));
    }
}
