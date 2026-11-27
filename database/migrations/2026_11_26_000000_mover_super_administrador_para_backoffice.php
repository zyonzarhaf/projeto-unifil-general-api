<?php

use App\Services\OrganizacaoTeamResolver;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\PermissionRegistrar;

/*
 * super-administrador deixa de ser papel por organização: passa a ser
 * atribuído no team TEAM_SUPER_ADMINISTRADOR. Outros papéis e vínculos ficam como estão
 */
return new class extends Migration
{
    public function up(): void
    {
        $tableNames = config('permission.table_names');
        $roleId = DB::table($tableNames['roles'])->where('name', 'super-administrador')->value('id');

        if (! $roleId) {
            return;
        }

        $vinculos = DB::table($tableNames['model_has_roles'])
            ->where('role_id', $roleId)
            ->where('team_id', '!=', OrganizacaoTeamResolver::TEAM_SUPER_ADMINISTRADOR)
            ->get();

        foreach ($vinculos->unique(fn ($v) => $v->model_type.'#'.$v->model_id) as $vinculo) {
            DB::table($tableNames['model_has_roles'])->insertOrIgnore([
                'role_id' => $roleId,
                'model_type' => $vinculo->model_type,
                'model_id' => $vinculo->model_id,
                'team_id' => OrganizacaoTeamResolver::TEAM_SUPER_ADMINISTRADOR,
            ]);

        }

        DB::table($tableNames['model_has_roles'])
            ->where('role_id', $roleId)
            ->where('team_id', '!=', OrganizacaoTeamResolver::TEAM_SUPER_ADMINISTRADOR)
            ->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        // A organização de origem de cada vínculo não é guardada no up
    }
};
