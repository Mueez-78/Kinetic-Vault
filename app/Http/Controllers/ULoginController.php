<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ULoginController extends Controller
{
    // 1. Function to Display Login Page
    public function showForm()
    {
        return view('account.login');
    }

    // 2. Function that check emial and password 
    public function login(Request $request)
    {
        // Check if user have fill it
        $incomingFields = $request->validate([
            'login_email' => 'required',
            'login_password' => 'required'
        ]);

        // Database checking process
        if (Auth::attempt(['email' => $incomingFields['login_email'], 'password' => $incomingFields['login_password']])) {
            // If Success: Create new session and redirect to UI
            $request->session()->regenerate();

            // Different route for admin
            if (Auth::user()->role === 'admin') {
                return redirect('/admin/dashboard'); // Bring Admin to dashboard
            }
            return redirect()->intended('/home');
        }

        // If Failed: Send Back to login page 
        return back()->withErrors([
            'login_email' => 'Sorry, your email and password not match.',
        ])->onlyInput('login_email'); // Kekalkan e-mel yang ditaip supaya tak perlu taip semula
    }

    // 3. Logout function
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect('/');
    }
}