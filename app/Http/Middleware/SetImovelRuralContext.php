<?php

namespace App\Http\Middleware;

use App\Services\JwtService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetImovelRuralContext
{
    public function __construct(protected JwtService $jwtService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $imovelRuralId = $this->jwtService->getClaim('imovel_rural_id');

        if ($imovelRuralId) {
            app()->instance('current_imovel_rural_id', (int) $imovelRuralId);
        }

        return $next($request);
    }
}
