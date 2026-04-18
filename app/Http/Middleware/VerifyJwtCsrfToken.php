<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifyJwtCsrfToken
{
    public function __construct(protected JwtService $jwtService) {}

    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldSkip($request)) {
            return $next($request);
        }

        $csrfFromToken = $this->jwtService->getClaim('csrf_token');

        if ($csrfFromToken === null) {
            return $next($request);
        }

        $csrfFromHeader = $request->header('X-XSRF-TOKEN');

        if ($csrfFromHeader !== $csrfFromToken) {
            return response()->json(['message' => 'CSRF token mismatch.'], 419);
        }

        return $next($request);
    }

    protected function shouldSkip(Request $request): bool
    {
        return in_array($request->method(), ['GET', 'HEAD', 'OPTIONS']);
    }
}
