<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogApiRequests
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $startTime = microtime(true);

        $response = $next($request);

        $duration = round((microtime(true) - $startTime) * 1000, 2);

        $this->logRequest($request, $response, $duration);

        return $response;
    }

    /**
     * Log the request and response details.
     */
    private function logRequest(Request $request, Response $response, float $duration): void
    {
        $logData = [
            'method' => $request->method(),
            'url' => $request->fullUrl(),
            'status' => $response->getStatusCode(),
            'duration_ms' => $duration,
            'ip' => $request->ip(),
            'user_id' => $request->user()?->id,
            'organization_id' => $request->user()?->organization_id,
        ];

        // Log based on status code
        if ($response->getStatusCode() >= 500) {
            Log::channel('api')->error('API Request', $logData);
        } elseif ($response->getStatusCode() >= 400) {
            Log::channel('api')->warning('API Request', $logData);
        } else {
            Log::channel('api')->info('API Request', $logData);
        }
    }
}
