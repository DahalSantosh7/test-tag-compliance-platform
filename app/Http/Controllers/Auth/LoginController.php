<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle a login attempt.
     */
    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Same message for a wrong email or wrong password, so registered emails are not revealed (FR-01)
        if (! Auth::attempt($credentials)) {
            return back()
                ->withErrors(['email' => 'These login details are incorrect.'])
                ->onlyInput('email');
        }

        // Inactive accounts are logged straight back out (UC-01, A2)
        if (! Auth::user()->is_active) {
            Auth::logout();

            return back()
                ->withErrors(['email' => 'This account is unavailable. Please contact the administrator.'])
                ->onlyInput('email');
        }

        // New session ID after login, to prevent session fixation
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    /**
     * Log the user out and end the session.
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}