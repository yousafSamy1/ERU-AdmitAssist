<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StudentController extends Controller
{
    public function dashboard()
    {
        return view('student.dashboard');
    }

    public function profile()
    {
        $user = User::find(Auth::id());
        return view('student.profile', compact('user'));
    }

    public function profileUpdate(Request $request)
    {
        try {
            $id = Auth::id();

            // -- Validate --
            $rules = [
                'name'  => 'nullable|string|max:255',
                'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            ];

            if ($request->filled('new_password')) {
                $rules['current_password'] = 'required';
                $rules['new_password']     = 'required|min:6|confirmed';
            }

            $request->validate($rules);

            // -- Name --
            if ($request->filled('name')) {
                DB::table('users')->where('id', $id)->update(['name' => $request->name]);
            }

            // -- Photo --
            if ($request->hasFile('photo') && $request->file('photo')->isValid()) {
                $file = $request->file('photo');
                $ext  = $file->getClientOriginalExtension();
                $filename = time() . rand(100, 999) . '.' . $ext;
                $dest = public_path('upload/admin_images');

                // Create dir if missing
                if (!is_dir($dest)) {
                    mkdir($dest, 0777, true);
                }

                $file->move($dest, $filename);

                // Update DB
                $affected = DB::table('users')->where('id', $id)->update(['photo' => $filename]);

                Log::info('Photo update', [
                    'user_id'  => $id,
                    'filename' => $filename,
                    'affected' => $affected,
                ]);
            }

            // -- Password --
            if ($request->filled('new_password')) {
                if (!Hash::check($request->current_password, User::find($id)->password)) {
                    return back()->with(['message' => 'Current password is incorrect!', 'alert-type' => 'error']);
                }
                DB::table('users')->where('id', $id)->update([
                    'password' => Hash::make($request->new_password)
                ]);
            }

            return back()->with(['message' => 'Profile updated successfully!', 'alert-type' => 'success']);

        } catch (\Exception $e) {
            Log::error('Profile update error: ' . $e->getMessage());
            return back()->with(['message' => 'Error: ' . $e->getMessage(), 'alert-type' => 'error']);
        }
    }
}
