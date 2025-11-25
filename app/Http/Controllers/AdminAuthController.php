<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminAuthController extends Controller
{
    /**
     * Show admin login form
     */
    public function showLoginForm()
    {
    // Deprecated: admin now logs in via unified /login form.
    return redirect()->route('login');
    }

    /**
     * Handle admin login
     */
    public function login(Request $request)
    {
    // Deprecated: unified login now handles admin. Redirect to normal login.
    return redirect()->route('login');
    }    /**
     * Handle admin logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    // Redirect to unified login route (deprecated /admin-login removed)
    return redirect()->route('login')->with('success', 'Successfully logged out.');
    }

    /**
     * Show admin dashboard
     */
    public function dashboard()
    {
        return view('admin.dashboard');
    }
}
