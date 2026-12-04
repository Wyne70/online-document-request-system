<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Validation\Rules\Password as PasswordRule;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    /** Show the "forgot password" form. */
    public function requestForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Send a password reset link.
     * The response never reveals whether the email exists.
     */
    public function sendResetLink(Request $request)
    {
        // Rate limit reset requests: max 3 per email+IP per 10 minutes,
        // and 10 per IP per 10 minutes, to prevent token farming.
        $emailKey = 'password-reset:'.strtolower((string) $request->input('email')).'|'.$request->ip();
        $ipKey = 'password-reset-ip:'.$request->ip();

        if (RateLimiter::tooManyAttempts($emailKey, 3) || RateLimiter::tooManyAttempts($ipKey, 10)) {
            $seconds = max(RateLimiter::availableIn($emailKey), RateLimiter::availableIn($ipKey));

            return back()->with('error', 'Too many password reset attempts. Please try again in '.ceil($seconds / 60).' minute(s).');
        }

        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
        ]);

        $status = Password::sendResetLink($request->only('email'));

        // Count the attempt regardless of outcome (no account enumeration).
        RateLimiter::hit($emailKey, 600);
        RateLimiter::hit($ipKey, 600);

        // Both "reset link sent" and "user not found" show the SAME neutral
        // message so the form cannot be used to discover registered emails.
        $message = $status === Password::RESET_LINK_SENT
            ? 'If that email address is registered, a password reset link has been sent. Please check your inbox.'
            : 'If that email address is registered, a password reset link has been sent. Please check your inbox.';

        return back()->with('success', $message);
    }

    /** Show the "set a new password" form for a valid token. */
    public function resetForm(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    /** Validate and persist the new password. */
    public function reset(Request $request)
    {
        $request->validate([
            'token' => ['required'],
            'email' => ['required', 'email'],
            'password' => ['required', 'confirmed', PasswordRule::defaults()],
        ], [
            'password.confirmed' => 'The password confirmation does not match.',
            'password.min' => 'The password must be at least 8 characters.',
            'password.mixed' => 'The password must contain both letters and numbers.',
            'password.letters' => 'The password must contain letters.',
            'password.numbers' => 'The password must contain numbers.',
        ]);

        $status = Password::reset($request->only('email', 'password', 'password_confirmation', 'token'), function (User $user, string $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();

            // Invalidate other sessions if the observer is set up; harmless otherwise.
        });

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('success', 'Your password has been reset successfully. You can now log in with your new password.')
            : back()->withInput($request->only('email'))
                ->with('error', 'This password reset link is invalid or has expired. Please request a new one.');
    }
}
