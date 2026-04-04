<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\AdmissionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;

class AdminController extends Controller
{
    // ─── Dashboard ────────────────────────────────────────────────────────────
    public function AdminDashboard()
    {
        $totalUsers          = User::count();
        $totalApplications   = AdmissionRequest::count();
        $pendingApplications = AdmissionRequest::where('status', 'pending')->count();
        $acceptedStudents    = AdmissionRequest::where('status', 'accepted')->count();

        $recentRequests = AdmissionRequest::latest()->limit(8)->get();

        return view('admin.index', compact(
            'totalUsers', 'totalApplications', 'pendingApplications', 'acceptedStudents', 'recentRequests'
        ));
    }

    // ─── Users ────────────────────────────────────────────────────────────────
    public function users(Request $request)
    {
        $query = User::query();
        
        // Filter by search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%'.$request->search.'%')
                  ->orWhere('email', 'like', '%'.$request->search.'%');
            });
        }

        // Filter by role
        if ($request->role) {
            $query->where('role', $request->role);
        }

        $users = $query->orderByDesc('created_at')->paginate(15);
        return view('admin.users.index', compact('users'));
    }

    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$id,
            'role' => 'required|in:admin,student',
            'status' => 'required|in:active,inactive',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->status = $request->status;
        $user->phone = $request->phone;
        
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
            $file->move(public_path('upload/admin_images'), $filename);
            $user->photo = $filename;
        }

        $user->save();

        return redirect()->route('admin.users')->with(['message' => 'User updated successfully.', 'alert-type' => 'success']);
    }

    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        if ($user->id === Auth::id()) {
            return back()->with(['message' => 'You cannot delete yourself!', 'alert-type' => 'error']);
        }

        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return back()->with(['message' => 'Cannot delete the only remaining admin!', 'alert-type' => 'error']);
        }

        $user->delete();
        return back()->with(['message' => 'User deleted successfully.', 'alert-type' => 'success']);
    }

    // ─── Profile / Password / Logout ─────────────────────────────────────────
    public function AdminProfile()
    {
        $profileData = User::find(Auth::id());
        return view('admin.admin_profile_view', compact('profileData'));
    }

    public function AdminchangePassword()
    {
        return view('admin.admin_change_password');
    }

    public function AdminUpdatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|confirmed',
        ]);

        if (!Hash::check($request->old_password, auth()->user()->password)) {
            return back()->with(['message' => 'Old password does not match!', 'alert-type' => 'error']);
        }

        User::whereId(auth()->user()->id)->update([
            'password' => Hash::make($request->new_password)
        ]);

        return back()->with(['message' => 'Password changed successfully!', 'alert-type' => 'success']);
    }

    public function store(Request $request)
    {
        $id = Auth::id();
        $data = User::find($id);
        $data->name = $request->name ?? $data->name;
        $data->email    = $request->email    ?? $data->email;
        
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = rand().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('upload/admin_images'), $filename);
            $data->photo = $filename;
        }
        $data->save();
        return back()->with(['message' => 'Profile updated.', 'alert-type' => 'success']);
    }

    public function AdminLogout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
