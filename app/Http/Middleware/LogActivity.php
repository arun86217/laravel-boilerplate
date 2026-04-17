<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LogActivity
{
    /**
     * Log all state-changing requests (POST, PUT, DELETE)
     * Records: user, IP, method, path, timestamp
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Log only state-changing requests
        if (in_array($request->method(), ['POST', 'PUT', 'DELETE', 'PATCH'])) {
            $this->logActivity($request, $response);
        }

        return $response;
    }

    /**
     * Log the activity to activity log
     */
    private function logActivity(Request $request, Response $response)
    {
        $logData = [
            'timestamp' => now()->toDateTimeString(),
            'user_id' => auth()->id() ?? 'guest',
            'user_name' => auth()->user()?->name ?? 'guest',
            'ip_address' => $request->ip(),
            'method' => $request->method(),
            'path' => $request->path(),
            'status' => $response->status(),
            'user_agent' => $request->userAgent(),
        ];

        // Log to activity channel
        Log::channel('activity')->info('Activity logged', $logData);
    }
}
