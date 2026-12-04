<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

/**
 * Dedicated administrator login (/admin/login).
 *
 * Same users table and password hashes — no duplicate accounts. Only users
 * with role=admin may authenticate here; student accounts are rejected with
 * a clear message. Multiple simultaneous admin sessions on different
 * devices are fully supported (no single-session enforcement).
 */
class AdminLoginController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 60;

    /** Show the dedicated admin login page. */
    public function showLoginForm(Request $request)
    {
        $user = $request->user();

        if ($user) {
            // Already-authenticated users never see a login form; only real
            // admins proceed to the dashboard.
            return $user->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('student.dashboard');
        }

        return view('auth.admin-login');
    }

    /** Authenticate administrators only. */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);

        $email = strtolower(trim($credentials['email']));
        $throttleKey = 'admin-login:' . $email . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. Please try again in ' . $seconds . ' seconds.',
            ]);
        }

        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if (
            !$user ||
            !$user->password ||
            !Hash::check($credentials['password'], $user->password)
        ) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            throw ValidationException::withMessages([
                'email' => 'Invalid email address or password.',
            ]);
        }

        // Deactivated/blocked accounts can never authenticate.
        if (in_array($user->status, ['inactive', 'blocked'], true)) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            throw ValidationException::withMessages([
                'email' => 'Your account has been ' . $user->status . ". Please contact the registrar's office.",
            ]);
        }

        // Only admins may pass this gate.
        if ($user->role !== 'admin') {
            RateLimiter::clear($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'This page is for administrator accounts only. Please use the student login.',
            ]);
        }

        RateLimiter::clear($throttleKey);

        Auth::guard('web')->login($user, $request->boolean('remember'));

        // Session ID regeneration — kept for security; does not affect other
        // devices because each device owns its own session record.
        $request->session()->regenerate();

        $request->session()->flash('success', 'Welcome back, ' . $user->name . '!');

        return redirect()->intended(route('admin.dashboard'));
    }
}
