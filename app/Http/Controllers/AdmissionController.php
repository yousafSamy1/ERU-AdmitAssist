<?php

namespace App\Http\Controllers;

use App\Models\AdmissionRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\AdmissionAccepted;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AdmissionController extends Controller
{
    public function index()
    {
        return view('admission.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:admission_requests,email',
            'phone' => 'required|string|max:20',
            'high_school_grade' => 'required|string|max:10',
            'major_interest' => 'required|string',
            'message' => 'nullable|string',
        ]);

        AdmissionRequest::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'high_school_grade' => $request->high_school_grade,
            'major_interest' => $request->major_interest,
            'message' => $request->message,
            'status' => 'pending',
        ]);

        return back()->with('success', 'Your application has been submitted successfully! We will contact you soon.');
    }

    public function adminIndex()
    {
        $requests = AdmissionRequest::latest()->get();
        return view('admin.admission.index', compact('requests'));
    }

    public function accept($id)
    {
        $admissionRequest = AdmissionRequest::findOrFail($id);
        
        // Check if user already exists
        if (User::where('email', $admissionRequest->email)->exists()) {
            return back()->with('error', 'A user with this email already exists.');
        }

        $password = Str::random(10);
        
        $user = User::create([
            'name' => $admissionRequest->full_name,
            'email' => $admissionRequest->email,
            'password' => Hash::make($password),
            'role' => 'student',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $admissionRequest->update(['status' => 'accepted']);

        // Send Email
        Mail::to($user->email)->send(new AdmissionAccepted($user, $password));

        return back()->with('success', 'Application accepted. Student account created and email sent.');
    }

    public function reject($id)
    {
        $admissionRequest = AdmissionRequest::findOrFail($id);
        $admissionRequest->update(['status' => 'rejected']);

        return back()->with('success', 'Application rejected.');
    }
}
