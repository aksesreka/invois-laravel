<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckBanned
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        // 1. If user is logged in AND is banned
        if ($user && $user->banned_at) {

            // 2. Allow them to access ONLY the 'banned' page or 'logout'
            // We use route names to check where they are going
            if ($request->routeIs('banned') || $request->routeIs('logout')) {
                return $next($request);
            }

            // 3. Otherwise, force redirect to 'banned'
            return redirect()->route('banned');
        }

        // 4. If user is NOT banned, but tries to visit '/banned', go to dashboard
        if ($user && !$user->banned_at && $request->routeIs('banned')) {
            return redirect()->route('dashboard');
        }

        return $next($request);
    }
}
