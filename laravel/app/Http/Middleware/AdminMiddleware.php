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
        if (!auth()->check() || (!auth()->user()->hasRole('admin') && !auth()->user()->isAdmin())) {
            return redirect()->route('login')->with('error', 'UNAUTHORIZED ACCESS: SPATIE ADMIN ROLE REQUIRED.');
        }

        return $next($request);
    }
}
