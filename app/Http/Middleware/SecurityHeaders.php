<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Add security headers to response
     * Prevents: Clickjacking, MIME sniffing, XSS attacks
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Prevent clickjacking attacks
        $response->header('X-Frame-Options', 'DENY');

        // Prevent MIME type sniffing
        $response->header('X-Content-Type-Options', 'nosniff');

        // Enable browser XSS protection
        $response->header('X-XSS-Protection', '1; mode=block');

        // Content Security Policy
        // 'unsafe-inline' is kept for style-src only (inline <style> blocks in layout).
        // Scripts are restricted to self + the Bootstrap CDN — no unsafe-inline/eval.
        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' https://cdn.jsdelivr.net",
            "style-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net",
            "img-src 'self' data:",
            "font-src 'self' https://cdn.jsdelivr.net",
            "connect-src 'self'",
            "frame-ancestors 'none'",
            "base-uri 'self'",
            "form-action 'self'",
        ]);
        $response->header('Content-Security-Policy', $csp);

        // Force HTTPS (only in production)
        if (app()->environment('production')) {
            $response->header('Strict-Transport-Security', 'max-age=63072000; includeSubDomains; preload');
        }

        // Control how much referrer information is shared
        $response->header('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Restrict browser features and permissions
        $response->header('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');

        return $response;
    }
}
