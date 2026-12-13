<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyApiBaseFromSession
{
    public function handle(Request $request, Closure $next): Response
    {
        $baseUrl = $request->session()->get('motis_base_url');

        if (is_string($baseUrl) && $baseUrl !== '') {
            config()->set('motis.base_url', rtrim($baseUrl, '/'));
        }

        return $next($request);
    }
}
