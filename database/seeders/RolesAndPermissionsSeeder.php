<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $allPermissions = array_unique(array_merge(
            $this->superAdminPermissions(),
            $this->adminPermissions(),
            $this->membroPermissions()
        ));

        foreach ($allPermissions as $permission) {
            Permission::findOrCreate($permission, 'api');
        }

        $superAdmin = Role::findOrCreate('super-admin', 'api');
        $superAdmin->syncPermissions($this->superAdminPermissions());

        $admin = Role::findOrCreate('admin', 'api');
        $admin->syncPermissions($this->adminPermissions());

        $membro = Role::findOrCreate('membro', 'api');
        $membro->syncPermissions($this->membroPermissions());
    }

    /** @return list<string> */
    private function superAdminPermissions(): array
    {
        return [
            'organizacoes.*',
            'organizacoes.access',
            'metodologias.*',
            'metodologias.access',
            'usuarios.access-cross-organizacao',
            'usuarios.list',
            'usuarios.list-cross-organizacao',
            'usuarios.show',
            'usuarios.show-cross-organizacao',
            'usuarios.view-organizacoes',
            'usuarios.view-role',
            'usuarios.create',
            'usuarios.assign-organizacoes',
            'usuarios.assign-role-admin',
            'usuarios.update',
            'usuarios.update-cross-organizacao',
            'usuarios.delete',
            'usuarios.delete-cross-organizacao',
        ];
    }

    /** @return list<string> */
    private function adminPermissions(): array
    {
        return [
            'usuarios.access',
            'usuarios.list',
            'usuarios.show',
            'usuarios.view-role',
            'usuarios.create',
            'usuarios.assign-role-admin',
            'usuarios.update',
            'usuarios.delete',
            'projetos.*',
            'projetos.access',
            'tarefas.*',
            'tarefas.access',
            'etapas.*',
            'etapas.access',
            'comentarios.*',
            'comentarios.access',
            'status.*',
            'status.access',
            'papeis.*',
            'papeis.access',
            'organizacao-context.access',
            'organizacao-context.list',
            'organizacao-context.update',
            'projeto-context.list',
            'projeto-context.update',
            'metodologias.*',
            'metodologias.access',
        ];
    }

    /** @return list<string> */
    private function membroPermissions(): array
    {
        return [
            'projetos.*',
            'projetos.access',
            'tarefas.*',
            'tarefas.access',
            'etapas.*',
            'etapas.access',
            'comentarios.*',
            'comentarios.access',
            'status.*',
            'status.access',
            'papeis.*',
            'papeis.access',
            'organizacao-context.list',
            'organizacao-context.access',
            'organizacao-context.update',
            'projeto-context.list',
            'projeto-context.update',
            'metodologias.access',
            'metodologias.list',
            'metodologias.show',
        ];
    }
}
