<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ProviderMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            \Log::debug('ProviderMiddleware role check', [
                'user_id' => $request->user()->id,
                'role' => $request->user()->role,
            ]);

            if ($request->user()->role === 'provider') {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized action.');
    }
}
