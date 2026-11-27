<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Colunas que nenhum model, request ou resource usa:
 * - etapas.data_inicio/data_fim: a etapa só tem ordem e duração
 * - tarefas.data_vencimento: só o seeder preenchia (cópia do prazo do projeto); o fim da tarefa é data_fim
 * - organizacoes.status e db_*: sobras do multi-banco por tenant
 */
return new class extends Migration
{
    private const COLUNAS_DE_BANCO = ['database', 'db_host', 'db_port', 'db_username', 'db_password', 'db_driver'];

    public function up(): void
    {
        Schema::table('etapas', function (Blueprint $table) {
            $table->dropColumn(['data_inicio', 'data_fim']);
        });

        Schema::table('tarefas', function (Blueprint $table) {
            $table->dropColumn('data_vencimento');
        });

        Schema::table('organizacoes', function (Blueprint $table) {
            $table->dropColumn(['status', ...self::COLUNAS_DE_BANCO]);
        });
    }

    // As colunas voltam vazias
    public function down(): void
    {
        Schema::table('etapas', function (Blueprint $table) {
            $table->date('data_inicio')->nullable();
            $table->date('data_fim')->nullable();
        });

        Schema::table('tarefas', function (Blueprint $table) {
            $table->date('data_vencimento')->nullable();
        });

        Schema::table('organizacoes', function (Blueprint $table) {
            $table->integer('status')->nullable();
            $table->string('database')->nullable();
            $table->string('db_host')->nullable();
            $table->string('db_port')->nullable();
            $table->string('db_username')->nullable();
            $table->text('db_password')->nullable();
            $table->string('db_driver')->nullable();
        });
    }
};
