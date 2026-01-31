<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyStaticApiToken
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
            $token = $request->header('x-api-key'); // ✅ Fix: match header
            $validToken = 'Zxy5663$!@#thisBiobox';
            // config('api.access_token');

    \Log::info([
        'token_received' => $token,
        'validToken' => $validToken,
        'headers' => $request->headers->all(),
         'header_token' => $request->header('x-api-key'),
    ]);

    if (empty($token) || !hash_equals($validToken, (string) $token)) {
        return response()->json(['message' => 'Unauthorized: Invalid API token.'], 401);
    }

    return $next($request);
    }
        
}
