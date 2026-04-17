<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InputSanitization
{
    /**
     * Sanitize all input data
     * Removes: null bytes, control characters, invalid UTF-8
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Sanitize all input
        $this->sanitizeInput($request);

        return $next($request);
    }

    /**
     * Recursively sanitize all input arrays
     */
    private function sanitizeInput(Request $request)
    {
        $input = $request->all();
        $sanitized = $this->sanitizeArray($input);
        $request->replace($sanitized);
    }

    /**
     * Sanitize array recursively
     */
    private function sanitizeArray(array $data): array
    {
        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $data[$key] = $this->sanitizeArray($value);
            } elseif (is_string($value)) {
                $data[$key] = $this->sanitizeString($value);
            }
        }
        return $data;
    }

    /**
     * Sanitize individual string
     */
    private function sanitizeString(string $value): string
    {
        // Remove null bytes
        $value = str_replace("\x00", '', $value);

        // Remove control characters (except newlines and tabs)
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value);

        // Remove invalid UTF-8 sequences
        $value = mb_convert_encoding($value, 'UTF-8', 'UTF-8');

        // Trim whitespace
        $value = trim($value);

        return $value;
    }
}
