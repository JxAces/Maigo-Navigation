<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use App\Models\Log;

class AuthController extends Controller
{
    /**
     * Display the login form.
     */
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request): RedirectResponse
    {
        // Validate the incoming request data
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ]);

        // Attempt to authenticate and log in the user
        if (Auth::attempt($credentials)) {
            // Regenerate the session to protect against session fixation
            $request->session()->regenerate();

            Log::create([
                'message' => 'User logged in: ' . Auth::user()->email,
            ]);

            // Redirect to the intended page or fallback to the admin dashboard
            return redirect()->intended(route('admin.dashboard'))->with('success', 'Welcome back!');
        }

        // Authentication failed; redirect back with an error message
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput();
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request): RedirectResponse
    {

        $email = Auth::check() ? Auth::user()->email : 'Unknown';

        // Log the logout event
        Log::create([
            'message' => 'User logged out: ' . $email,
        ]);


        Auth::logout();

        // Invalidate the user's session and regenerate the CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to the login page with a success message
        return redirect()->route('login')->with('success', 'Logged out successfully.');
    }
}
