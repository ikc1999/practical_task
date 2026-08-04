<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureUserIsActive
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && !Auth::user()->is_active) {
            // For web requests, log them out and redirect
            if (!$request->expectsJson()) {
                Auth::logout();
                return redirect()->route('login')->withErrors(['Your account has been deactivated.']);
            }
            // For API requests, return 403 immediately
            return response()->json(['error' => 'Your account has been deactivated.'], 403);
        }
        
        return $next($request);
    }
}
