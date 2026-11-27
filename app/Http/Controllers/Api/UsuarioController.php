<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UsuarioIndexRequest;
use App\Http\Requests\UsuarioStoreRequest;
use App\Http\Requests\UsuarioUpdateRequest;
use App\Http\Resources\UsuarioResource;
use App\Models\Usuario;
use App\Services\JwtAuthService;
use App\Services\OrganizacaoTeamResolver;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class UsuarioController extends Controller
{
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
        $validated = $request->validated();
        // Administrador não informa organização: o vínculo é com a da sessão
        $organizacoesPapeis = $validated['organizacoes_papeis']
            ?? [['organizacao_id' => app('current_organizacao_id'), 'papel' => $validated['papel'] ?? 'membro']];

        unset($validated['organizacoes_papeis'], $validated['papel']);

        $usuario = Usuario::create($validated);
        $usuario->organizacoes()->attach(array_column($organizacoesPapeis, 'organizacao_id'));

        foreach ($organizacoesPapeis as $organizacaoPapel) {
            setPermissionsTeamId($organizacaoPapel['organizacao_id']);
            $usuario->assignRole($organizacaoPapel['papel'] ?? 'membro');
        }

        $this->restaurarTeamDoContexto();

        $usuario->load(['organizacoes']);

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
            $authService->reemitir($usuario);

            return (new UsuarioResource($usuario->load(['organizacoes'])))->response();
        }

        $usuario = Usuario::paraUsuarioAutenticado('usuarios.atualizar-entre-organizacoes')
            ->findOrFail($id);
        $this->garantirQueGerencia($usuario, 'usuarios.atualizar-entre-organizacoes');

        $validated = $request->validated();
        $organizacoesPapeis = $validated['organizacoes_papeis']
            ?? (isset($validated['papel'])
                ? [['organizacao_id' => app('current_organizacao_id'), 'papel' => $validated['papel']]]
                : null);
        unset($validated['organizacoes_papeis'], $validated['papel']);

        $usuario->update($validated);

        if ($organizacoesPapeis !== null) {
            // Só quem atribui organizações altera o vínculo; os demais só mudam o papel no contexto
            if (Gate::allows('usuarios.atribuir-organizacoes')) {
                $organizacaoIds = array_column($organizacoesPapeis, 'organizacao_id');
                $currentIds = $usuario->organizacoes()->pluck('organizacao_id')->toArray();
                $removedIds = array_diff($currentIds, $organizacaoIds);

                $usuario->organizacoes()->sync($organizacaoIds);

                foreach ($removedIds as $orgId) {
                    setPermissionsTeamId($orgId);
                    $usuario->roles()->detach();
                }
            }

            foreach ($organizacoesPapeis as $organizacaoPapel) {
                setPermissionsTeamId($organizacaoPapel['organizacao_id']);

                if (isset($organizacaoPapel['papel'])) {
                    $usuario->syncRoles([$organizacaoPapel['papel']]);
                } elseif (! $usuario->roles()->exists()) {
                    $usuario->assignRole('membro');
                }
            }

            $this->restaurarTeamDoContexto();
        }

        $usuario->load(['organizacoes']);

        return (new UsuarioResource($usuario))->response();
    }

    public function destroy(Request $request, int $id): Response
    {
        Gate::authorize('usuarios.excluir');
        abort_if($id === $request->user()->id, 403, 'Não é possível excluir o próprio usuário');

        $usuario = Usuario::paraUsuarioAutenticado('usuarios.excluir-entre-organizacoes')
            ->findOrFail($id);
        $this->garantirQueGerencia($usuario, 'usuarios.excluir-entre-organizacoes');
        $usuario->delete();

        return response()->noContent();
    }

    // Administrador cria administradores, mas só altera e exclui membros
    private function garantirQueGerencia(Usuario $usuario, string $crossOrganizacaoAbility): void
    {
        if (Gate::allows($crossOrganizacaoAbility)) {
            return;
        }

        abort_unless($usuario->papelNaOrganizacaoAtual() === 'membro', 403, 'Sem permissão para alterar este usuário');
    }

    private function restaurarTeamDoContexto(): void
    {
        setPermissionsTeamId(
            app()->bound('current_organizacao_id')
                ? app('current_organizacao_id')
                : OrganizacaoTeamResolver::TEAM_SUPER_ADMINISTRADOR
        );
    }
}
