<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UsuarioIndexRequest;
use App\Http\Requests\UsuarioStoreRequest;
use App\Http\Requests\UsuarioUpdateRequest;
use App\Http\Resources\UsuarioResource;
use App\Models\Usuario;
use App\Services\JwtAuthService;
use App\Services\UsuarioService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class UsuarioController extends Controller
{
    public function __construct(protected UsuarioService $usuarioService) {}

    public function index(UsuarioIndexRequest $request): JsonResponse
    {
        Gate::authorize('usuarios.listar');

        $query = Usuario::paraUsuarioAutenticado('usuarios.listar-entre-organizacoes');

        $usuarios = QueryBuilder::for($query)
            ->with(['organizacoes'])
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('nome'),
                AllowedFilter::partial('sobrenome'),
                AllowedFilter::partial('email'),
            ])
            ->allowedSorts(['id', 'nome', 'sobrenome', 'email'])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return UsuarioResource::collection($usuarios)->response();
    }

    public function store(UsuarioStoreRequest $request): JsonResponse
    {
        $usuario = $this->usuarioService->criar($request);

        return (new UsuarioResource($usuario))->response()->setStatusCode(201);
    }

    public function show(Request $request, int $id): JsonResponse
    {
        if ($id === $request->user()->id) {
            return (new UsuarioResource($request->user()->load(['organizacoes'])))->response();
        }

        Gate::authorize('usuarios.visualizar');

        $usuario = Usuario::paraUsuarioAutenticado('usuarios.visualizar-entre-organizacoes')
            ->with(['organizacoes'])
            ->findOrFail($id);

        return (new UsuarioResource($usuario))->response();
    }

    public function update(UsuarioUpdateRequest $request, JwtAuthService $authService, int $id): JsonResponse
    {
        if ($request->editaASiMesmo()) {
            $usuario = $request->user();
            $usuario->update($request->validated());

            // Nome e e-mail vão no token: o front lê o usuário dele
            // (token null no SPA: vai nos cookies)
            $token = $authService->reemitir($usuario);

            return (new UsuarioResource($usuario->load(['organizacoes'])))
                ->additional(['token' => $token])
                ->response();
        }

        $usuario = Usuario::paraUsuarioAutenticado('usuarios.atualizar-entre-organizacoes')
            ->findOrFail($id);
        $usuario = $this->usuarioService->atualizar($request, $usuario);

        return (new UsuarioResource($usuario))->response();
    }

    public function destroy(Request $request, int $id): Response
    {
        Gate::authorize('usuarios.excluir');
        abort_if($id === $request->user()->id, 403, 'Não é possível excluir o próprio usuário');

        $usuario = Usuario::paraUsuarioAutenticado('usuarios.excluir-entre-organizacoes')
            ->findOrFail($id);
        $this->usuarioService->garantirQueGerencia($usuario, 'usuarios.excluir-entre-organizacoes');
        $usuario->delete();

        return response()->noContent();
    }
}
