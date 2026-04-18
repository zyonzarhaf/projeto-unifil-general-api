<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['projetos', 'etapas', 'tarefas', 'comentarios', 'status', 'metodologias', 'papeis'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->unsignedInteger('tenant_id')->nullable();
            });
        }
    }

    public function down(): void
    {
        $tables = ['projetos', 'etapas', 'tarefas', 'comentarios', 'status', 'metodologias', 'papeis'];

        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $blueprint) {
                $blueprint->dropColumn('tenant_id');
            });
        }
    }
};
