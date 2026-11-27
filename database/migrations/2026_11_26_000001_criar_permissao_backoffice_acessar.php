<?php

use Illuminate\Database\Migrations\Migration;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/*
 * backoffice.acessar: só o super-administrador tem. O front usa para saber que o
 * usuário não seleciona organização nem projeto
 */
return new class extends Migration
{
    public function up(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissao = Permission::findOrCreate('backoffice.acessar', 'api');
        Role::query()->where('name', 'super-administrador')->where('guard_name', 'api')
            ->first()?->givePermissionTo($permissao);

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        Permission::query()->where('name', 'backoffice.acessar')->where('guard_name', 'api')->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
};
