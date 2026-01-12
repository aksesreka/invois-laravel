<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BusinessComplete
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth()->user();

        // If user is logged in, is NOT super admin, and has NO business_id
        if ($user && $user->role !== 'super_admin' && is_null($user->business_id)) {
            // Redirect them to the setup page
            return redirect()->route('business.create');
        }

        return $next($request);
    }
}
