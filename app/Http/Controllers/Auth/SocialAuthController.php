<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\SocialAuthService;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class SocialAuthController extends Controller
{
    /** Redirect the user to the provider's official OAuth page. */
    public function redirect(string $provider)
    {
        if (!SocialAuthService::isConfigured($provider)) {
            return redirect()
                ->route('login')
                ->with('error', ucfirst($provider) . ' sign-in is not yet configured. Please log in with your email and password.');
        }

        return Socialite::driver($provider)->redirect();
    }

    /** Handle the OAuth callback from the provider. */
    public function callback(Request $request, string $provider)
    {
        if (!SocialAuthService::isConfigured($provider)) {
            return redirect()->route('login')
                ->with('error', ucfirst($provider) . ' sign-in is not configured.');
        }

        try {
            $oauthUser = Socialite::driver($provider)->user();
        } catch (\Throwable $e) {
            // User cancelled authorization, denied access, or provider error.
            return redirect()
                ->route('login')
                ->with('error', ucfirst($provider) . ' sign-in was cancelled or failed. Please try again or log in with your email and password.');
        }

        if (!$oauthUser->getId()) {
            return redirect()->route('login')
                ->with('error', ucfirst($provider) . ' did not return a valid account. Please log in with your email and password.');
        }

        SocialAuthService::loginOrRegister($provider, $oauthUser);

        return redirect()->route('student.dashboard');
    }
}
