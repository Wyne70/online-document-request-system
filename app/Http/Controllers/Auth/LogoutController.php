<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogoutController extends Controller
{
    /**
     * Log out the authenticated user. `idle=1` is set by the client-side
     * inactivity timer so the user sees the correct expiry message.
     */
    public function logout(Request $request)
    {
        $wasIdle = $request->boolean('idle');

        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with(
                $wasIdle ? 'error' : 'success',
                $wasIdle
                    ? 'Your session has expired due to 5 minutes of inactivity. Please log in again.'
                    : 'You have successfully logged out.'
            );
    }
}
