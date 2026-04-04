<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApplicationAcceptedMail;
use App\Mail\FinalAdmissionMail;

class AdminApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.applications.index', compact('applications'));
    }

    public function show($id)
    {
        $application = Application::with('user')->findOrFail($id);
        return view('admin.applications.show', compact('application'));
    }

    public function updateStatus(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
            'admin_message' => 'nullable|string'
        ]);

        $application->status = $request->status;
        $application->admin_message = $request->admin_message;
        $application->save();

        if ($request->status == 'accepted') {
            Mail::to($application->email_address)->send(new ApplicationAcceptedMail($application));
        }

        return back()->with([
            'message' => 'Application status updated to ' . ucfirst($request->status),
            'alert-type' => $request->status == 'accepted' ? 'success' : 'warning'
        ]);
    }

    public function confirmPayment(Request $request, $id)
    {
        $application = Application::findOrFail($id);
        
        if ($application->status !== 'payment_pending') {
            return back()->with(['message' => 'Application is not awaiting payment confirmation.', 'alert-type' => 'error']);
        }

        $application->status = 'final_accepted';
        
        $msg = "Your payment has been verified. Please visit the university campus within 3 days to collect your University ID and submit physical files.";
        if ($request->filled('admin_message')) {
            $msg = $request->admin_message;
        }
        $application->admin_message = $msg;
        $application->save();

        Mail::to($application->email_address)->send(new FinalAdmissionMail($application));

        return back()->with(['message' => 'Payment confirmed! Final admission approved.', 'alert-type' => 'success']);
    }
}
