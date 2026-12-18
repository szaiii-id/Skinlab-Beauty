<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Symfony\Component\HttpFoundation\Response;

/**
 * Baseline response hardening. CSP starts in Report-Only mode so a rollout
 * can be observed before enforcement; the nonce is shared with Blade so the
 * inline appearance script and styles keep working once enforced.
 */
class AddSecurityHeaders
{
    public function handle($request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        $request->attributes->set('csp-nonce', $nonce);

        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        if ($request->secure()) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains',
            );
        }

        $policy = str_replace(
            '{nonce}',
            $nonce,
            (string) config('security.csp'),
        );

        $response->headers->set(
            config('security.csp_enforce')
                ? 'Content-Security-Policy'
                : 'Content-Security-Policy-Report-Only',
            $policy,
        );

        return $response;
    }
}
