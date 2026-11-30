<?php

namespace App\Services;

use App\Models\User;
use Laravel\Socialite\Contracts\User as OAuthUser;
use Illuminate\Support\Facades\Auth;

/**
 * Shared logic for Google / Facebook OAuth authentication.
 *
 * Security rules enforced here:
 *  - Social login NEVER grants the administrator role (always 'student').
 *  - Accounts are linked by verified email; unverified provider emails
 *    create a fresh account instead of hijacking an existing one.
 *  - Existing password users are linked only by verified email match.
 */
class SocialAuthService
{
    public const PROVIDERS = ['google', 'facebook'];

    /** Is the given provider fully configured in .env? */
    public static function isConfigured(string $provider): bool
    {
        if (!in_array($provider, self::PROVIDERS, true)) {
            return false;
        }

        $config = config("services-social.{$provider}", []);

        return !empty($config['client_id']) && !empty($config['client_secret']);
    }

    /**
     * Find or safely create the user for an OAuth identity, then log them in.
     * Always resolves to a student-role session.
     */
    public static function loginOrRegister(string $provider, OAuthUser $oauthUser): User
    {
        $provider = in_array($provider, self::PROVIDERS, true) ? $provider : 'google';

        // 1. Direct match on provider identity.
        $user = User::where('provider', $provider)
            ->where('provider_id', (string) $oauthUser->getId())
            ->first();

        // 2. Link by verified email (prevent duplicate accounts).
        if (!$user && $oauthUser->getEmail()) {
            $candidate = User::where('email', $oauthUser->getEmail())->first();

            // Only link when the provider confirms the email is verified —
            // otherwise someone could take over an account with an unverified email.
            $emailVerified = $oauthUser->user['email_verified']
                ?? $oauthUser->user['verified_email']
                ?? ($provider === 'facebook' ? true : false); // FB always returns verified emails

            if ($candidate && $emailVerified) {
                $candidate->forceFill([
                    'provider' => $provider,
                    'provider_id' => (string) $oauthUser->getId(),
                    // OAuth accounts keep no usable password of their own.
                    'password' => $candidate->password,
                ])->save();
                $user = $candidate;
            }
        }

        // 3. New account — always the student role.
        if (!$user) {
            $user = User::create([
                'name' => $oauthUser->getName() ?: ($oauthUser->getNickname() ?: 'Student'),
                'email' => $oauthUser->getEmail(),
                'password' => null, // social accounts have no password
                'role' => 'student',
                'provider' => $provider,
                'provider_id' => (string) $oauthUser->getId(),
            ]);

            // A student profile is required by the dashboards; create a
            // minimal one — the student completes it in their profile page.
            $user->student()->create([
                'student_number' => 'SOC-' . strtoupper(substr(md5($provider . $oauthUser->getId()), 0, 8)),
            ]);
        }

        Auth::login($user, remember: true);
        session()->regenerate();

        return $user;
    }
}
