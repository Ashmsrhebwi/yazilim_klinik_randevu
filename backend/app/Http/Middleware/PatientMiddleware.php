<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PatientMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            \Log::debug('PatientMiddleware role check', [
                'user_id' => $request->user()->id,
                'role' => $request->user()->role,
            ]);

            if ($request->user()->role === 'patient') {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized action.');
    }
}
