<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class Base64Check
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $segment = $request->segment(2);
        
        if ($this->isValidBase64($segment)) {
            return $next($request);
        }

        // Return 404 if not valid
        abort(404);
    }

    /**
     * Check if a string is a valid Base64 encoded string.
     *
     * @param  string  $string
     * @return bool
     */
    private function isValidBase64($string)
    {
        if (base64_encode(base64_decode($string, true)) === $string) {
            return true;
        }

        return false;
    }
}
