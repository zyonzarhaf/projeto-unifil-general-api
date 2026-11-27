<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class PapeisEPermissoesSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $allPermissions = array_unique(array_merge(
            $this->superAdministradorPermissoes(),
            $this->administradorPermissoes(),
            $this->membroPermissoes()
        ));

        foreach ($allPermissions as $permission) {
            Permission::findOrCreate($permission, 'api');
        }

        $superAdministrador = Role::findOrCreate('super-administrador', 'api');
        $superAdministrador->syncPermissions($this->superAdministradorPermissoes());

        $administrador = Role::findOrCreate('administrador', 'api');
        $administrador->syncPermissions($this->administradorPermissoes());

        $membro = Role::findOrCreate('membro', 'api');
        $membro->syncPermissions($this->membroPermissoes());
    }

    /**
     * Backoffice: atribuído no team OrganizacaoTeamResolver::TEAM_SUPER_ADMINISTRADOR, sem
     * organização na sessão; não acessa dados das organizações (projetos etc.)
     *
     * @return list<string>
     */
    private function superAdministradorPermissoes(): array
    {
        return [
            // Discriminante do backoffice: o front esconde a seleção de organização/projeto
            'backoffice.acessar',
            'organizacoes.*',
            'organizacoes.acessar',
            'usuarios.acessar-entre-organizacoes',
            'usuarios.listar',
            'usuarios.listar-entre-organizacoes',
            'usuarios.visualizar',
            'usuarios.visualizar-entre-organizacoes',
            'usuarios.visualizar-organizacoes',
            'usuarios.criar',
            'usuarios.atribuir-papel-administrador',
            'usuarios.atribuir-organizacoes',
            'usuarios.atualizar',
            'usuarios.atualizar-entre-organizacoes',
            'usuarios.excluir',
            'usuarios.excluir-entre-organizacoes',
        ];
    }

    /** @return list<string> */
    private function administradorPermissoes(): array
    {
        return [
            'usuarios.acessar',
            'usuarios.listar',
            'usuarios.visualizar',
            'usuarios.criar',
            'usuarios.atribuir-papel-administrador',
            'usuarios.atualizar',
            'usuarios.excluir',
            'projetos.*',
            'projetos.acessar',
            'tarefas.*',
            'tarefas.acessar',
            'etapas.*',
            'etapas.acessar',
            'comentarios.*',
            'comentarios.acessar',
            'status.*',
            'status.acessar',
            'papeis.*',
            'papeis.acessar',
            'contexto-organizacao.acessar',
            'contexto-organizacao.listar',
            'contexto-organizacao.atualizar',
            'contexto-projeto.listar',
            'contexto-projeto.atualizar',
            'metodologias.*',
            'metodologias.acessar',
        ];
    }

    /** @return list<string> */
    private function membroPermissoes(): array
    {
        return [
            'projetos.*',
            'projetos.acessar',
            'tarefas.*',
            'tarefas.acessar',
            'etapas.*',
            'etapas.acessar',
            'comentarios.*',
            'comentarios.acessar',
            'status.*',
            'status.acessar',
            'papeis.*',
            'papeis.acessar',
            'contexto-organizacao.listar',
            'contexto-organizacao.acessar',
            'contexto-organizacao.atualizar',
            'contexto-projeto.listar',
            'contexto-projeto.atualizar',
            'metodologias.acessar',
            'metodologias.listar',
            'metodologias.visualizar',
        ];
    }
}
