<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveProjetoContext
{
    public function __construct(protected JwtService $jwtService) {}

    /**
     * @param  \Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $projetoId = $this->jwtService->getClaim('projeto_id');

        if ($projetoId) {
            app()->instance('current_projeto_id', (int) $projetoId);
        }

        return $next($request);
    }
}
