<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Routing\Middleware\ThrottleRequests;

/**
 * Fortify does not throttled its registration and password-reset routes.
 * Apply an application-level per-IP limit to those endpoints only, so the
 * rest of the web middleware group is unaffected.
 */
class ThrottleSensitiveEndpoints extends ThrottleRequests
{
    private const ENDPOINTS = [
        'register' => 'register',
        'forgot-password' => 'forgot_password',
        'reset-password' => 'reset_password',
    ];

    public function handle($request, Closure $next, $maxAttempts = 60, $decayMinutes = 1, $prefix = '')
    {
        $endpoint = self::ENDPOINTS[$request->path()] ?? null;

        if (! $request->isMethod('post') || $endpoint === null) {
            return $next($request);
        }

        return parent::handle(
            $request,
            $next,
            (int) config("security.rate_limits.{$endpoint}", 5),
            1,
            'public',
        );
    }
}
