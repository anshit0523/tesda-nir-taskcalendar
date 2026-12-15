<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /**
     * Display the login page.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Authenticate personnel.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {

            $request->session()->regenerate();

            $user = Auth::user();

            // Require email verification before allowing access.
          if (!$user->hasVerifiedEmail()) {
    return redirect()->route('verification.notice')
        ->with('warning', 'Please verify your email address before accessing the system.');
}

            // Redirect according to the user's assigned role.
            return match ($user->role?->role_name) {
                'Administrator' => redirect()->route('admin.dashboard'),
                'Regional Director' => redirect()->route('director.dashboard'),
                'HR' => redirect()->route('hr.dashboard'),
                'Regular Staff' => redirect()->route('regular-staff.dashboard'),
                'JO / Non-Regular Staff' => redirect()->route('jo-staff.dashboard'),
                default => tap(redirect()->route('login'), function () {
                    Auth::logout();
                }),
            };
        }

        throw ValidationException::withMessages([
            'email' => 'The provided credentials do not match our records.',
        ]);
    }

    /**
     * Log out the authenticated personnel.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
