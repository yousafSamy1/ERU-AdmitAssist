<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        // If already has an application, redirect to status
        if ($user->application) {
            return redirect()->route('student.application.status');
        }
        return view('student.application.apply', compact('user'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->application) {
            return redirect()->route('student.application.status');
        }

        // Validate basic required fields
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|in:Male,Female',
            'nationality' => 'required|string|max:255',
            'country_of_residence' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'address' => 'required|string',
            'phone_number' => 'required|string|max:255',
            'email_address' => 'required|email|max:255',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:255',
            
            'high_school_name' => 'required|string|max:255',
            'high_school_country' => 'required|string|max:255',
            'high_school_graduation_year' => 'required|digits:4',
            'high_school_certificate_type' => 'required|string|max:255',
            'high_school_score' => 'required|string|max:255',
            'major_applied_for' => 'required|string|max:255',
            'preferred_faculty' => 'required|string|max:255',

            // Files (Required)
            'personal_photo' => 'required|image|max:5120',
            'national_id_front' => 'nullable|image|max:5120',
            'national_id_back' => 'nullable|image|max:5120',
            'birth_certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'high_school_certificate' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'high_school_transcript' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $data = $request->except(['_token']);
        $data['user_id'] = $user->id;
        $data['status'] = 'pending';

        // Handle File Uploads
        $fileFields = [
            'personal_photo', 'national_id_front', 'national_id_back', 'birth_certificate',
            'high_school_certificate', 'high_school_transcript', 'passport_copy', 'student_visa',
            'translated_high_school_certificate', 'certificate_equivalency', 'english_language_certificate',
            'personal_statement', 'recommendation_letter', 'cv_resume', 'certificates_of_achievement',
            'extracurricular_activities_certificates', 'sports_certificates', 'medical_check_report',
            'vaccination_record', 'military_status_document'
        ];

        foreach ($fileFields as $field) {
            if ($request->hasFile($field) && $request->file($field)->isValid()) {
                $file = $request->file($field);
                $filename = time() . '_' . $field . '_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
                $dest = public_path('upload/applications/' . $user->id);
                if (!is_dir($dest)) {
                    mkdir($dest, 0777, true);
                }
                $file->move($dest, $filename);
                $data[$field] = 'upload/applications/' . $user->id . '/' . $filename;
            }
        }

        Application::create($data);

        return redirect()->route('student.application.status')->with(['message' => 'Application submitted successfully!', 'alert-type' => 'success']);
    }

    public function status()
    {
        $user = Auth::user();
        $application = $user->application;

        if (!$application) {
            return redirect()->route('student.application.apply');
        }

        return view('student.application.status', compact('application'));
    }

    public function uploadPayment(Request $request)
    {
        $user = Auth::user();
        $application = $user->application;

        if (!$application || $application->status !== 'accepted') {
            return back()->with(['message' => 'Invalid action.', 'alert-type' => 'error']);
        }

        $request->validate([
            'payment_receipt' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if ($request->hasFile('payment_receipt') && $request->file('payment_receipt')->isValid()) {
            $file = $request->file('payment_receipt');
            $filename = time() . '_receipt_' . rand(100, 999) . '.' . $file->getClientOriginalExtension();
            $dest = public_path('upload/applications/' . $user->id);
            if (!is_dir($dest)) {
                mkdir($dest, 0777, true);
            }
            $file->move($dest, $filename);
            
            $application->payment_receipt = 'upload/applications/' . $user->id . '/' . $filename;
            $application->status = 'payment_pending';
            $application->save();

            return back()->with(['message' => 'Payment receipt uploaded successfully. Awaiting admin confirmation.', 'alert-type' => 'success']);
        }

        return back()->with(['message' => 'Failed to upload receipt.', 'alert-type' => 'error']);
    }
}
