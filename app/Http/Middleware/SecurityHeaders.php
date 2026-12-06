<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Baseline security headers on every web response.
 * No Content-Security-Policy yet: Google AdSense loads scripts and frames from many rotating domains,
 * so a CSP should be added (report-only first) once the ad setup is final.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $headers = $response->headers;
        $headers->set('X-Frame-Options', 'SAMEORIGIN');
        $headers->set('X-Content-Type-Options', 'nosniff');
        $headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');
        if ($request->isSecure()) {
            $headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }
        // Only the live site may be indexed; staging (and any other non-production copy) is hidden from search engines.
        if (app()->environment('staging')) {
            $headers->set('X-Robots-Tag', 'noindex, nofollow');
        }
        $headers->remove('X-Powered-By');
        if (! headers_sent()) {
            header_remove('X-Powered-By'); // added by PHP itself (expose_php), outside the Response object
        }

        return $response;
    }
}
