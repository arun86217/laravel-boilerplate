<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Cache\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class RateLimiting
{
    /**
     * Rate limit requests by IP address
     * Default: 100 requests per 60 seconds per IP
     */
    protected $limiter;

    public function __construct(RateLimiter $limiter)
    {
        $this->limiter = $limiter;
    }

    public function handle(Request $request, Closure $next): Response
    {
        // Get client IP address
        $ip = $request->ip();

        // Create unique key for this IP
        $key = 'rate_limit:' . $ip;

        // Maximum requests allowed (customize as needed)
        $maxRequests = 100;

        // Time period in seconds
        $decaySeconds = 60;

        // Check if IP exceeded limit
        if ($this->limiter->tooManyAttempts($key, $maxRequests)) {
            return response()->json(
                [
                    'message' => 'Too many requests. Please try again later.',
                    'retry_after' => $this->limiter->availableIn($key),
                ],
                429
            );
        }

        // Increment the request count
        $this->limiter->hit($key, $decaySeconds);

        $response = $next($request);

        // Add rate limit headers to response
        return $response
            ->header('X-RateLimit-Limit', $maxRequests)
            ->header('X-RateLimit-Remaining', max(0, $maxRequests - $this->limiter->attempts($key)))
            ->header('X-RateLimit-Reset', $this->limiter->resetAfter($key));
    }
}
