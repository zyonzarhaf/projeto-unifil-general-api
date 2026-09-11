<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ProjetoCtxSwitchRequest;
use App\Http\Resources\ProjetoCtxResource;
use App\Models\Projeto;
use App\Services\Auth\TokenDeliveryStrategy;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ProjetoCtxController extends Controller
{
    public function __construct(
        protected JwtService $jwtService,
        protected TokenDeliveryStrategy $delivery,
    ) {}

    public function index(Request $request): JsonResponse
    {
        Gate::authorize('projeto-context.list');

        $projetos = QueryBuilder::for(Projeto::query())
            ->with(['metodologia'])
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('titulo'),
            ])
            ->allowedSorts(['id', 'titulo'])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return ProjetoCtxResource::collection($projetos)->response();
    }

    public function switch(ProjetoCtxSwitchRequest $request): JsonResponse
    {
        Gate::authorize('projeto-context.update');

        $projeto = Projeto::find($request->projeto_id);

        if (! $projeto) {
            return response()->json(['error' => 'Projeto não encontrado'], 404);
        }

        $this->jwtService->blacklistCurrentToken();

        $usuario = $request->user();

        $claims = array_merge($this->delivery->prepare(), [
            'usuario_nome' => $usuario->nome,
            'usuario_sobrenome' => $usuario->sobrenome,
            'usuario_usuario' => $usuario->usuario,
            'usuario_email' => $usuario->email,
            'usuario_papel' => $usuario->getRoleNames()->first() ?? 'membro',
            'organizacao_id' => app('current_organizacao_id'),
            'organizacao_nome' => app('current_organizacao')->nome,
            'projeto_id' => $projeto->id,
            'projeto_titulo' => $projeto->titulo,
            'permissions' => $usuario->getPermissionsViaRoles()->pluck('name')->toArray(),
        ]);
        $token = $this->jwtService->createToken($usuario, $claims, ['permissions']);
        $visibleToken = $this->delivery->deliver($token);

        return response()->json([
            'data' => [
                'message' => 'Projeto selecionado',
                'projeto_id' => $projeto->id,
                'token' => $visibleToken,
            ],
        ]);
    }
}
