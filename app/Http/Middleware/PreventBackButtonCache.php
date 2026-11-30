<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sends no-store cache headers on authenticated pages so the browser's
 * Back button can never render a cached dashboard after logout.
 */
class PreventBackButtonCache
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Streamed/binary responses (e.g. CSV export) cannot have headers set
        // this way — leave them untouched.
        if (! method_exists($response, 'header')) {
            return $response;
        }

        return $response->header('Cache-Control', 'no-cache, no-store, max-age=0, must-revalidate')
            ->header('Pragma', 'no-cache')
            ->header('Expires', 'Sat, 01 Jan 2000 00:00:00 GMT');
    }
}
