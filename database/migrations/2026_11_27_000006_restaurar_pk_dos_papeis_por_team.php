<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * make_spatie_team_id_nullable tirou a PK de model_has_roles/permissions para
 * aceitar team_id nulo. Desde que o backoffice usa o team 0
 * (OrganizacaoTeamResolver::TEAM_SUPER_ADMINISTRADOR), team_id nunca é nulo:
 * volta a ser obrigatório e a PK volta (a mesma do Spatie com teams)
 */
return new class extends Migration
{
    public function up(): void
    {
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $teamFk = $columnNames['team_foreign_key'];

        Schema::table($tableNames['model_has_roles'], function (Blueprint $table) use ($tableNames, $columnNames, $teamFk) {
            $table->unsignedBigInteger($teamFk)->nullable(false)->change();
            $table->primary(
                [$teamFk, $columnNames['role_pivot_key'] ?? 'role_id', $columnNames['model_morph_key'], 'model_type'],
                $tableNames['model_has_roles'].'_pkey'
            );
        });

        Schema::table($tableNames['model_has_permissions'], function (Blueprint $table) use ($tableNames, $columnNames, $teamFk) {
            $table->unsignedBigInteger($teamFk)->nullable(false)->change();
            $table->primary(
                [$teamFk, $columnNames['permission_pivot_key'] ?? 'permission_id', $columnNames['model_morph_key'], 'model_type'],
                $tableNames['model_has_permissions'].'_pkey'
            );
        });
    }

    public function down(): void
    {
        $tableNames = config('permission.table_names');
        $teamFk = config('permission.column_names.team_foreign_key');

        foreach (['model_has_roles', 'model_has_permissions'] as $chave) {
            Schema::table($tableNames[$chave], function (Blueprint $table) use ($tableNames, $chave, $teamFk) {
                $table->dropPrimary($tableNames[$chave].'_pkey');
                $table->unsignedBigInteger($teamFk)->nullable()->change();
            });
        }
    }
};
