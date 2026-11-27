<?php

namespace App\Http\Middleware;

use App\Models\Organizacao;
use App\Services\JwtService;
use App\Services\OrganizacaoTeamResolver;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class ResolveOrganizacaoContext
{
    public function __construct(protected JwtService $jwtService) {}

    /**
     * @param  \Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Sem organização na sessão valem só os papéis do backoffice
        setPermissionsTeamId(OrganizacaoTeamResolver::TEAM_SUPER_ADMINISTRADOR);

        $organizacaoId = $this->jwtService->getClaim('organizacao_id');

        if (! $organizacaoId) {
            return $next($request);
        }

        /** @var Organizacao|null $organizacao */
        $organizacao = Cache::remember("organizacao:{$organizacaoId}", 3600, fn () => Organizacao::query()->find($organizacaoId));

        if (! $organizacao) {
            return $next($request);
        }

        app()->instance('current_organizacao_id', $organizacao->id);
        app()->instance('current_organizacao', $organizacao);
        setPermissionsTeamId($organizacao->id);

        return $next($request);
    }
}
