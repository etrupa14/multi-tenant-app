<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTenantContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            // Ensure the authenticated user has an organization
            if (!auth()->user()->organization_id) {
                return response()->json([
                    'message' => 'User does not belong to any organization.',
                ], 403);
            }
        }

        return $next($request);
    }
}
