<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('tenants', 'organizacoes');

        Schema::rename('tenants_usuarios', 'organizacoes_usuarios');

        Schema::table('organizacoes_usuarios', function (Blueprint $table) {
            $table->renameColumn('tenant_id', 'organizacao_id');
            $table->dropColumn('role');
        });

        $tables = ['projetos', 'etapas', 'tarefas', 'comentarios', 'status', 'metodologias', 'papeis'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->renameColumn('tenant_id', 'organizacao_id');
            });
        }
    }

    public function down(): void
    {
        $tables = ['projetos', 'etapas', 'tarefas', 'comentarios', 'status', 'metodologias', 'papeis'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->renameColumn('organizacao_id', 'tenant_id');
            });
        }

        Schema::table('organizacoes_usuarios', function (Blueprint $table) {
            $table->renameColumn('organizacao_id', 'tenant_id');
            $table->string('role')->default('membro');
        });

        Schema::rename('organizacoes_usuarios', 'tenants_usuarios');

        Schema::rename('organizacoes', 'tenants');
    }
};
