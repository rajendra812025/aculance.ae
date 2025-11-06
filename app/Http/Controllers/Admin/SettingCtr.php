<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class SettingCtr extends Controller
{
    public function index()
        {
            if (!session()->has('user_id')) {
                return redirect('/admin/login')->with('error', 'Please log in first.');
            }
              
            return view('admin.change_pass');
        }

    public function updatePassword(Request $request)
        {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|min:6',
                'confirm_password' => 'required|same:new_password',
            ]);

            $userType = session('user_type');
            $userId = session('user_id');

            if (!$userId || !$userType) {
                return back()->with('error', 'User not authenticated.');
            }
            // Handle Admin password change
            if ($userType === 'admin') {
                $admin = DB::table('admins')->where('id', $userId)->first();

                if (!$admin || !Hash::check($request->current_password, $admin->password)) {
                    return back()->with('error', 'Current password is incorrect.');
                }
                if (Hash::check($request->new_password, $admin->password)) {
                    return back()->with('error', 'New password cannot be the same as the old password.');
                }
                DB::table('admins')->where('id', $userId)->update([
                    'password' => Hash::make($request->new_password),
                ]);
                session()->flush(); // logout
                return redirect()->route('login')->with('success', 'Password changed successfully. Please log in again.');
            }

            // Handle Client password change
            if ($userType === 'client' || $userType === 'admin-as-client') {
                $client = DB::table('clients')->where('id', $userId)->first();

                if (!$client || !Hash::check($request->current_password, $client->password)) {
                    return back()->with('error', 'Current password is incorrect.');
                }
                if (Hash::check($request->new_password, $client->password)) {
                    return back()->with('error', 'New password cannot be the same as the old password.');
                }
                DB::table('clients')->where('id', $userId)->update([
                    'password' => Hash::make($request->new_password),
                ]);
                session()->flush(); // logout
                return redirect()->route('login')->with('success', 'Password changed successfully. Please log in again.');
            }
            return back()->with('error', 'Invalid user type.');
        }
    
}
