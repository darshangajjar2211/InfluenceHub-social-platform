<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class InfluencerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Ensure user is authenticated and is an influencer
        if (Auth::check() && Auth::user()->role === 'influencer') {
            return $next($request);
        }

        return redirect()->back()->with('error', 'Unauthorized Access. Influencers Only.');
    }
}
