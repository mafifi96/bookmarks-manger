<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class ThrottleBookmarkStore
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $key = 'create-bookmark:'. $request->user()->id;

        if(RateLimiter::tooManyAttempts($key , 5))
        {
            $seconds = RateLimiter::availableIn($key);

            return response()->json([
                'message' => "too many requests , try again in {$seconds}"
            ],429);
        }

        RateLimiter::hit($key);

        return $next($request);
    }
}
