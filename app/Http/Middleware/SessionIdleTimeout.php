<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Server-side inactivity timeout (300 s = 5 minutes).
 *
 * Every authenticated request updates last_activity. When the gap between
 * the previous request and now exceeds the idle limit, the user is logged
 * out and sent to the login page with a clear message.
 *
 * The session destroy is done via Auth::logout() + invalidate() and the
 * message is flashed BEFORE the redirect so it lands on the fresh session
 * carried by the redirect's Set-Cookie.
 */
class SessionIdleTimeout
{
    /**
     * Idle timeout in seconds (default 30 min, configurable via
     * SESSION_IDLE_SECONDS). Multi-device friendly: this only expires the
     * CURRENT device's session — other devices keep working.
     */
    public static function idleSeconds(): int
    {
        return max(120, (int) env('SESSION_IDLE_SECONDS', 1800));
    }

    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        $session = $request->session();
        $last = $session->get('last_activity_at');
        $idle = self::idleSeconds();

        if ($last && (now()->timestamp - $last) > $idle) {
            $minutes = (int) round($idle / 60);
            $message = "Your session has expired after {$minutes} minutes of inactivity. Please log in again.";

            Auth::logout();
            $session->invalidate();
            $session->regenerateToken();

            // Flash AFTER invalidating, onto the fresh session that the
            // redirect's Set-Cookie will hand to the login request.
            $session->flash('error', $message);

            return redirect()->route('login');
        }

        // Touch the activity timestamp on every authenticated request.
        $session->put('last_activity_at', now()->timestamp);

        return $next($request);
    }
}
