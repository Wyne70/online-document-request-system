<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use App\Http\Middleware\EnsureUserRole;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {

        // Production runs behind Render's TLS-terminating reverse proxy.
        // Trusting the forwarded headers (X-Forwarded-Proto / Host / For)
        // makes Laravel generate https:// URLs, set the session cookie as
        // "Secure" and keep CSRF working on all mobile browsers.
        // Render's egress IPs vary, so trust every hop but only accept the
        // standard X-Forwarded-* headers.
        if (env('APP_ENV') === 'production') {
            $middleware->trustProxies(at: '*');
        }

        // Register custom middleware aliases
        $middleware->alias([
            'role' => EnsureUserRole::class,
        ]);

        // Back-button protection: authenticated pages must never be served
        // from the browser cache after logout.
        $middleware->web(append: [
            \App\Http\Middleware\PreventBackButtonCache::class,
        ]);

        // Server-side 5-minute inactivity timeout (authoritative).
        $middleware->web(append: [
            \App\Http\Middleware\SessionIdleTimeout::class,
        ]);

        // When an authenticated user hits a guest-only page (e.g. /login),
        // send them to the role dashboard instead of the homepage, so the
        // homepage "Student Login" button never appears to do nothing.
        $middleware->redirectUsersTo(function (Request $request) {
            $user = $request->user();

            if ($user && method_exists($user, 'isAdmin') && $user->isAdmin()) {
                return route('admin.dashboard');
            }

            return route('student.dashboard');
        });

    })
    ->withExceptions(function (Exceptions $exceptions): void {

        // Configure JSON exception responses
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

    })->create();