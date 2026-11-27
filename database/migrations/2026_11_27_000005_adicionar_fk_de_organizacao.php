<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * organizacao_id passa a ser obrigatório e chave estrangeira. Nas tabelas de
 * domínio, RESTRICT: excluir organização com dados continua barrado (a API
 * responde 409 antes, em Organizacao::temVinculos)
 */
return new class extends Migration
{
    private const TABELAS_DE_DOMINIO = [
        'projetos', 'metodologias', 'etapas', 'tarefas', 'status', 'papeis', 'comentarios',
    ];

    public function up(): void
    {
        foreach (self::TABELAS_DE_DOMINIO as $tabela) {
            Schema::table($tabela, function (Blueprint $table) {
                $table->integer('organizacao_id')->nullable(false)->change();
                $table->foreign('organizacao_id')->references('id')->on('organizacoes')->restrictOnDelete();
            });
        }

        Schema::table('organizacoes_usuarios', function (Blueprint $table) {
            $table->foreign('organizacao_id')->references('id')->on('organizacoes')->cascadeOnDelete();
            $table->foreign('usuario_id')->references('id')->on('usuarios')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('organizacoes_usuarios', function (Blueprint $table) {
            $table->dropForeign(['organizacao_id']);
            $table->dropForeign(['usuario_id']);
        });

        foreach (self::TABELAS_DE_DOMINIO as $tabela) {
            Schema::table($tabela, function (Blueprint $table) {
                $table->dropForeign(['organizacao_id']);
                $table->integer('organizacao_id')->nullable()->change();
            });
        }
    }
};
