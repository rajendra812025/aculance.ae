<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Client;
use App\Models\Menu;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    // public function login(Request $request)
    // {
    //     if (Auth::guard('admin')->attempt($request->only('email', 'password'))) {
    //         return redirect()->route('dashboard');
    //     }
    //     return back()->withErrors(['email' => 'Invalid credentials']);
    // }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        // First, check if the user is an admin
        $admin = DB::table('admins')->where('email', $request->email)->first();
        if ($admin && Hash::check($request->password, $admin->password)) {
            // Admin can log in as Admin
            session([
                'user_type' => 'admin',
                'user_id' => $admin->id,
                'user_name' => $admin->name,
                'user_email' => $admin->email,
            ]);
            return redirect()->route('dashboard');
        }
        // Then, check if the user is an clients
        $client = DB::table('clients')->where('email', $request->email)->first();

        if ($client) {
            if ($client->status != 1) {
                return back()->with('error', 'Your account is inactive. Please contact the admin.');
            }
            // Allow admin to log in as employee using admin password
            $isAdminLoginAsClient = isset($client->admin_password) && Hash::check($request->password, $client->admin_password);
            // Employee logging in with their own password
            $isClientLogin = Hash::check($request->password, $client->password);

            if ($isClientLogin || $isAdminLoginAsClient) {
                session([
                    'user_type' => $isAdminLoginAsClient ? 'admin-as-client' : 'client',
                    'user_id' => $client->id,                    
                    'user_name' => $client->name,
                    'user_email' => $client->email,
                    'user_mobile' => $client->mobile,
                ]);
                return redirect()->route('dashboard');
            }
        }
        return back()->with('error', 'Invalid Email or Password.');
    } 

    public function dashboard()
    {
        if (!session()->has('user_id')) {
                return redirect('/admin/login')->with('error', 'Please log in first.');
            }

            $userType = session('user_type');
            $userId = session('user_id');

        if ($userType === 'client' || $userType === 'admin-as-client') {
            // For client or admin logged in as client
            $totalMenu = Menu::where('client_id', $userId)->count();
            $totalCategory = Category::where('client_id', $userId)->count();
            $totalClient = null; // not needed in client view (optional)
            // Get orders for this client
            $orders = DB::table('orders')
                ->join('menus', 'orders.menu_id', '=', 'menus.id')
                ->where('menus.client_id', $userId)
                ->select('orders.*', 'menus.title')
                ->get();
        } else {
            // For admin
            $totalMenu = Menu::count();
            $totalCategory = Category::count();
            $totalClient = Client::count();
            // Admin sees all orders
            $orders = DB::table('orders')
                ->join('menus', 'orders.menu_id', '=', 'menus.id')
                ->select('orders.*', 'menus.title')
                ->get();
        }
        return view('admin.dashboard', compact('totalMenu','totalCategory','totalClient','orders'));
    }

    public function logout()
        {
            session()->flush(); // Clear session
            return redirect('/admin/login')->with('success', 'Logged out successfully.');
        }

    // public function logout() {
    //     Auth::guard('admin')->logout();
    //     return redirect()->route('login');
    // }
}
