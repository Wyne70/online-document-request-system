<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    /** Max login attempts per email+IP window. */
    private const MAX_ATTEMPTS = 5;
    private const DECAY_SECONDS = 60;

    /**
     * Display the login page.
     * Authenticated users are routed to their dashboard (guest middleware
     * handles the same behaviour via redirectUsersTo).
     */
    public function showLoginForm(Request $request)
    {
        $user = $request->user();

        if ($user) {
            return $user->isAdmin()
                ? redirect()->route('admin.dashboard')
                : redirect()->route('student.dashboard');
        }

        return view('auth.login');
    }

    /**
     * Authenticate the user.
     *
     * Steps: validate -> rate limit -> attempt -> role check -> session
     * regeneration -> role-based redirect.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);

        // ---- Brute-force protection --------------------------------------
        $throttleKey = strtolower($credentials['email']) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, self::MAX_ATTEMPTS)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. Please try again in ' . $seconds . ' second' . ($seconds == 1 ? '' : 's') . '.',
            ]);
        }

        // ---- Attempt authentication --------------------------------------
        $user = User::where('email', $credentials['email'])->first();

        // Generic message — never reveals whether the email exists,
        // and never exposes the password.
        $genericError = 'Invalid email address or password.';

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            // Social-only accounts have no password to log in with.
            if ($user && $user->password === null) {
                $genericError = 'This account uses ' . ucfirst((string) $user->provider) . ' sign-in. Please use the ' . ucfirst((string) $user->provider) . ' button below.';
            }

            throw ValidationException::withMessages(['email' => $genericError]);
        }

        // ---- Blocked / inactive accounts ----------------------------------
        if (in_array($user->status, ['inactive', 'blocked'], true)) {
            RateLimiter::hit($throttleKey, self::DECAY_SECONDS);

            throw ValidationException::withMessages([
                'email' => 'Your account has been ' . $user->status . '. Please contact the registrar\'s office.',
            ]);
        }

        // ---- Role guard (server-side only; role never trusted from input) --
        if (!in_array($user->role, ['student', 'admin'], true)) {
            RateLimiter::clear($throttleKey);

            return redirect()->route('login')->with(
                'error',
                'Your account has an invalid role. Please contact the administrator.'
            );
        }

        // ---- Success: clear the throttle, fixate-safe session -------------
        RateLimiter::clear($throttleKey);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        // Welcome notification
        session()->flash('success', 'Welcome back, ' . $user->name . '! You have been logged in successfully.');

        return $user->isAdmin()
            ? redirect()->intended(route('admin.dashboard'))
            : redirect()->intended(route('student.dashboard'));
    }
}
