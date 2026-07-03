<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrganizacaoCtxSwitchRequest;
use App\Http\Resources\OrganizacaoCtxResource;
use App\Services\Auth\TokenDeliveryStrategy;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class OrganizacaoCtxController extends Controller
{
    public function __construct(
        protected JwtService $jwtService,
        protected TokenDeliveryStrategy $delivery,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $usuario = $request->user();

        $organizacoes = QueryBuilder::for($usuario->organizacoes())
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('nome'),
            ])
            ->allowedSorts(['id', 'nome'])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        $organizacoes->getCollection()->each(function ($organizacao) use ($usuario) {
            setPermissionsTeamId($organizacao->id);
            $organizacao->spatie_role = $usuario->getRoleNames()->first() ?? 'membro';
        });

        return OrganizacaoCtxResource::collection($organizacoes)->response();
    }

    public function switch(OrganizacaoCtxSwitchRequest $request): JsonResponse
    {
        $usuario = $request->user();

        $organizacao = $usuario->organizacoes()->where('organizacao_id', $request->organizacao_id)->first();

        if (! $organizacao) {
            return response()->json(['error' => 'Sem acesso a esta organização'], 403);
        }

        $this->jwtService->blacklistCurrentToken();

        $claims = array_merge($this->delivery->prepare(), ['organizacao_id' => $organizacao->id]);
        $token = $this->jwtService->createToken($usuario, $claims);
        $visibleToken = $this->delivery->deliver($token);

        return response()->json([
            'data' => [
                'message' => 'Organização selecionada',
                'organizacao_id' => $organizacao->id,
                'token' => $visibleToken,
            ],
        ]);
    }
}
