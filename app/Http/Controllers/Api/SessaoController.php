<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SessaoStoreRequest;
use App\Http\Resources\OrganizacaoResource;
use App\Http\Resources\ProjetoResource;
use App\Models\Organizacao;
use App\Models\Projeto;
use App\Models\Scopes\OrganizacaoScope;
use App\Models\Usuario;
use App\Services\Auth\TokenDeliveryStrategy;
use App\Services\JwtService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class SessaoController extends Controller
{
    public function __construct(
        protected JwtService $jwtService,
        protected TokenDeliveryStrategy $delivery,
    ) {}

    /**
     * Sem organização na sessão: só as organizações do usuário.
     * Com organização na sessão: organizações + projetos da organização da sessão.
     */
    public function index(Request $request): JsonResponse
    {
        $usuario = $request->user();

        if ($resposta = $this->recusarBackoffice($usuario)) {
            return $resposta;
        }

        $papeisPorOrganizacao = $this->papeisPorOrganizacao($usuario);

        $organizacoes = $usuario->organizacoes()->orderBy('organizacoes.id')->get()
            ->each(fn ($organizacao) => $organizacao->papel = $papeisPorOrganizacao[$organizacao->id] ?? 'membro');

        $data = ['organizacoes' => OrganizacaoResource::collection($organizacoes)];

        if (app()->bound('current_organizacao_id') && Gate::allows('contexto-projeto.listar')) {
            $projetos = Projeto::query()->with(['metodologia', 'status'])->orderBy('id')->get();

            $data['projetos'] = ProjetoResource::collection($projetos);
        }

        return response()->json(['data' => $data]);
    }

    /**
     * Atualiza organização e/ou projeto da sessão e reemite o token.
     * Organização omitida: usa a da sessão. Projeto omitido: limpa o projeto.
     */
    public function store(SessaoStoreRequest $request): JsonResponse
    {
        $usuario = $request->user();

        if ($resposta = $this->recusarBackoffice($usuario)) {
            return $resposta;
        }

        $organizacao = $request->filled('organizacao_id')
            ? $usuario->organizacoes()->where('organizacao_id', $request->organizacao_id)->first()
            : (app()->bound('current_organizacao') ? app('current_organizacao') : null);

        if (! $organizacao) {
            return response()->json(['error' => 'Sem acesso a esta organização'], 403);
        }

        $this->usarPermissoesDaOrganizacao($usuario, $organizacao);

        $projeto = null;

        if ($request->filled('projeto_id')) {
            $projeto = Projeto::withoutGlobalScope(OrganizacaoScope::class)
                ->where('organizacao_id', $organizacao->id)
                ->find($request->projeto_id);

            if (! $projeto || ! Gate::allows('contexto-projeto.atualizar')) {
                return response()->json(['error' => 'Sem acesso a este projeto'], 403);
            }
        }

        $this->jwtService->blacklistCurrentToken();

        $claims = array_merge($this->delivery->prepare(), [
            'usuario_nome' => $usuario->nome,
            'usuario_sobrenome' => $usuario->sobrenome,
            'usuario_usuario' => $usuario->usuario,
            'usuario_email' => $usuario->email,
            'usuario_papel' => $usuario->getRoleNames()->first() ?? 'membro',
            'organizacao_id' => $organizacao->id,
            'organizacao_nome' => $organizacao->nome,
            'projeto_id' => $projeto?->id,
            'projeto_titulo' => $projeto?->titulo,
            'permissions' => $usuario->getPermissionsViaRoles()->pluck('name')->toArray(),
        ]);
        $token = $this->jwtService->createToken($usuario, $claims, ['permissions']);
        $visibleToken = $this->delivery->deliver($token);

        return response()->json([
            'data' => [
                'message' => 'Sessão atualizada',
                'organizacao_id' => $organizacao->id,
                'projeto_id' => $projeto?->id,
                'token' => $visibleToken,
            ],
        ]);
    }

    /**
     * Troca o team do Spatie e descarta papéis/permissões em cache da organização anterior.
     */
    // Super-administrador é backoffice: não entra em organização nem projeto
    private function recusarBackoffice(Usuario $usuario): ?JsonResponse
    {
        return $usuario->isSuperAdministrador()
            ? response()->json(['error' => 'Super-administrador não seleciona organização nem projeto'], 403)
            : null;
    }

    private function usarPermissoesDaOrganizacao(Usuario $usuario, Organizacao $organizacao): void
    {
        setPermissionsTeamId($organizacao->id);
        $usuario->unsetRelation('roles')->unsetRelation('permissions');
    }

    /** @return array<int, string> */
    private function papeisPorOrganizacao(Usuario $usuario): array
    {
        return DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_id', $usuario->id)
            ->where('model_has_roles.model_type', $usuario->getMorphClass())
            ->whereNotNull('model_has_roles.team_id')
            ->pluck('roles.name', 'model_has_roles.team_id')
            ->toArray();
    }
}
