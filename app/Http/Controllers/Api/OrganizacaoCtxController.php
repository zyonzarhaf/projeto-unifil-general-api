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

        setPermissionsTeamId($organizacao->id);

        $claims = array_merge($this->delivery->prepare(), [
            'usuario_nome' => $usuario->nome,
            'usuario_sobrenome' => $usuario->sobrenome,
            'usuario_usuario' => $usuario->usuario,
            'usuario_email' => $usuario->email,
            'usuario_papel' => $usuario->getRoleNames()->first() ?? 'membro',
            'organizacao_id' => $organizacao->id,
            'organizacao_nome' => $organizacao->nome,
            'projeto_id' => null,
            'projeto_titulo' => null,
            'permissions' => $usuario->getPermissionsViaRoles()->pluck('name')->toArray(),
        ]);
        $token = $this->jwtService->createToken($usuario, $claims, ['permissions']);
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
