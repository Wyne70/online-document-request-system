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
    /**
     * Maximum login attempts.
     */
    private const MAX_ATTEMPTS = 5;

    /**
     * Lockout duration in seconds.
     */
    private const DECAY_SECONDS = 60;

    /**
     * Display the login page.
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
     * Authenticate administrator and student accounts.
     */
    public function login(Request $request)
    {
        // Validate credentials.
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'password.required' => 'Please enter your password.',
        ]);

        // Normalize email without changing the password.
        $email = strtolower(trim($credentials['email']));
        $password = $credentials['password'];

        // Create a rate-limiting key.
        $throttleKey = $email . '|' . $request->ip();

        // Check login attempts.
        if (RateLimiter::tooManyAttempts(
            $throttleKey,
            self::MAX_ATTEMPTS
        )) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'Too many login attempts. Please try again in '
                    . $seconds . ' seconds.',
            ]);
        }

        // Find account regardless of email capitalization.
        $user = User::whereRaw(
            'LOWER(email) = ?',
            [$email]
        )->first();

        // Reject invalid credentials.
        if (
            !$user ||
            !$user->password ||
            !Hash::check($password, $user->password)
        ) {
            RateLimiter::hit(
                $throttleKey,
                self::DECAY_SECONDS
            );

            $message = 'Invalid email address or password.';

            // Explain when the account uses social login.
            if ($user && empty($user->password)) {
                $provider = ucfirst(
                    (string) ($user->provider ?? 'social')
                );

                $message = "This account uses {$provider} sign-in. "
                    . "Please use the appropriate sign-in button.";
            }

            throw ValidationException::withMessages([
                'email' => $message,
            ]);
        }

        // Check account status.
        if (in_array($user->status, ['inactive', 'blocked'], true)) {
            RateLimiter::hit(
                $throttleKey,
                self::DECAY_SECONDS
            );

            throw ValidationException::withMessages([
                'email' => 'Your account has been '
                    . $user->status
                    . '. Please contact the registrar\'s office.',
            ]);
        }

        // Allow only supported account roles.
        if (!in_array($user->role, ['student', 'admin'], true)) {
            RateLimiter::clear($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'Your account does not have a valid role. '
                    . 'Please contact the administrator.',
            ]);
        }

        // Clear failed login attempts.
        RateLimiter::clear($throttleKey);

        // Authenticate using the web guard.
        Auth::guard('web')->login(
            $user,
            $request->boolean('remember')
        );

        // Regenerate the session ID for security.
        $request->session()->regenerate();

        // Display welcome notification.
        $request->session()->flash(
            'success',
            'Welcome back, ' . $user->name . '!'
        );

        // Redirect according to account role.
        if ($user->role === 'admin') {
            return redirect()->intended(
                route('admin.dashboard')
            );
        }

        return redirect()->intended(
            route('student.dashboard')
        );
    }
}