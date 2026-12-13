<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sets defensive browser headers on every web response, including a strict
 * Content-Security-Policy that only allows the known asset origins.
 */
class AddSecurityHeaders
{
    private const CONTENT_SECURITY_POLICY =
        "default-src 'self'; "
        ."script-src 'self' https://unpkg.com; "
        ."style-src 'self' 'unsafe-inline' https://unpkg.com https://cdnjs.cloudflare.com; "
        .'font-src https://cdnjs.cloudflare.com; '
        ."img-src 'self' https://tile.openstreetmap.org https://unpkg.com data:; "
        ."connect-src 'self'; "
        ."frame-ancestors 'none'; "
        ."base-uri 'self'; "
        ."form-action 'self'";

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('Content-Security-Policy', self::CONTENT_SECURITY_POLICY);
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'no-referrer');
        $response->headers->set('Permissions-Policy', 'geolocation=(self), camera=(), microphone=(), payment=()');

        return $response;
    }
}
