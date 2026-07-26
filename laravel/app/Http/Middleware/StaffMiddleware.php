<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'AUTHENTICATION REQUIRED.');
        }

        $user = auth()->user();

        if (!$user->isStaff()) {
            return redirect()->route('shop')->with('error', 'UNAUTHORIZED: STAFF ACCESS REQUIRED.');
        }

        return $next($request);
    }
}
