<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Cors
{
    private const ALLOWED_ORIGINS = [
        'http://cpras.app.com:3000',
        'http://localhost:3000',
    ];

    private const CORS_HEADERS = [
        'Access-Control-Allow-Methods' => 'GET, POST, PUT, DELETE, OPTIONS',
        'Access-Control-Allow-Headers' => 'Content-Type, Authorization, X-Requested-With, Accept',
        'Access-Control-Allow-Credentials' => 'true',
    ];

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $origin = $request->header('Origin');

        if (!in_array($origin, self::ALLOWED_ORIGINS)) {
            return $request->getMethod() === 'OPTIONS' ? response('', 200) : $next($request);
        }

        // Handle preflight OPTIONS request
        if ($request->getMethod() === 'OPTIONS') {
            return $this->addCorsHeaders(response('', 200), $origin)
                ->header('Access-Control-Max-Age', '86400');
        }

        return $this->addCorsHeaders($next($request), $origin);
    }

    /**
     * Add CORS headers to response.
     */
    private function addCorsHeaders(Response $response, string $origin): Response
    {
        $response->header('Access-Control-Allow-Origin', $origin);

        foreach (self::CORS_HEADERS as $header => $value) {
            $response->header($header, $value);
        }

        return $response;
    }
}
