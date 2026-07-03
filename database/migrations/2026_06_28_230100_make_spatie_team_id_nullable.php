<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $teamFk = $columnNames['team_foreign_key'];

        // model_has_permissions
        DB::statement('ALTER TABLE '.$tableNames['model_has_permissions'].' DROP CONSTRAINT '.$tableNames['model_has_permissions'].'_pkey');
        Schema::table($tableNames['model_has_permissions'], function (Blueprint $table) use ($teamFk) {
            $table->unsignedBigInteger($teamFk)->nullable()->change();
        });

        // model_has_roles
        DB::statement('ALTER TABLE '.$tableNames['model_has_roles'].' DROP CONSTRAINT '.$tableNames['model_has_roles'].'_pkey');
        Schema::table($tableNames['model_has_roles'], function (Blueprint $table) use ($teamFk) {
            $table->unsignedBigInteger($teamFk)->nullable()->change();
        });
    }

    public function down(): void
    {
        $tableNames = config('permission.table_names');
        $columnNames = config('permission.column_names');
        $teamFk = $columnNames['team_foreign_key'];

        Schema::table($tableNames['model_has_permissions'], function (Blueprint $table) use ($teamFk) {
            $table->unsignedBigInteger($teamFk)->nullable(false)->change();
        });

        Schema::table($tableNames['model_has_roles'], function (Blueprint $table) use ($teamFk) {
            $table->unsignedBigInteger($teamFk)->nullable(false)->change();
        });
    }
};
