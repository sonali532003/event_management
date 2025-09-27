<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // agar aap users table me `role` column use kar rahe ho:
        if (! $request->user() || $request->user()->role !== 'admin') {
            // agar chaho to redirect kar sakte ho:
            return redirect()->route('dashboard')->with('error', 'You are not authorized to access that page.');
            // ya abort(403);
            // abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
