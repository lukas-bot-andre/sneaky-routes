<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Sets defensive browser headers on every web response, including a strict
 * Content-Security-Policy. All app assets are served from the same origin
 * (Font Awesome and Leaflet are bundled locally); the only third-party
 * origins are OpenStreetMap tiles and tile images. style-src keeps
 * 'unsafe-inline' because trip line badges carry route colors delivered by
 * the MOTIS API as inline style attributes.
 */
class AddSecurityHeaders
{
    private const CONTENT_SECURITY_POLICY =
        "default-src 'self'; "
        ."script-src 'self'; "
        ."style-src 'self' 'unsafe-inline'; "
        ."font-src 'self'; "
        ."img-src 'self' data: https://tile.openstreetmap.org; "
        ."connect-src 'self'; "
        ."manifest-src 'self'; "
        ."worker-src 'self'; "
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
