<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class JwtFromCookie
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->bearerToken()) {
            $payload = $request->cookie('token_payload');
            $signature = $request->cookie('token_signature');

            if ($payload && $signature) {
                $request->headers->set('Authorization', 'Bearer '.$payload.'.'.$signature);
            }
        }

        return $next($request);
    }
}
