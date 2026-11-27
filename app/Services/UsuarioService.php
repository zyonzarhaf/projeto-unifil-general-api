<?php

namespace App\Services;

use App\Http\Requests\UsuarioStoreRequest;
use App\Http\Requests\UsuarioUpdateRequest;
use App\Models\Usuario;
use Illuminate\Support\Facades\Gate;

/**
 * Criação e alteração de usuários por quem os gerencia (UsuarioController e canvas)
 */
class UsuarioService
{
    public function criar(UsuarioStoreRequest $request): Usuario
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

        return $usuario->load(['organizacoes']);
    }

    /** Outro usuário; a auto-edição fica no UsuarioController (reemite o token) */
    public function atualizar(UsuarioUpdateRequest $request, Usuario $usuario): Usuario
    {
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

        return $usuario->load(['organizacoes']);
    }

    // Administrador cria administradores, mas só altera e exclui membros
    public function garantirQueGerencia(Usuario $usuario, string $crossOrganizacaoAbility): void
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
