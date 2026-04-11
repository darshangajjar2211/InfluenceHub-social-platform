<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    /**
     * Show the specific admin login form
     */
    public function showAdminLogin()
    {
        return view('admin.login');
    }

    /**
     * Handle the admin login request
     */
    public function adminLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Attempt login securely against the admins table
        if (Auth::guard('admin')->attempt($credentials, $request->boolean('rememberMe'))) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard');
        }

        // Failed login
        return back()->with('error', 'Invalid admin credentials.')->onlyInput('email');
    }

    /**
     * Handle the admin logout request
     */
    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
