<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // nome → descricao (tables without existing descricao)
        Schema::table('status', fn (Blueprint $t) => $t->renameColumn('nome', 'descricao'));
        Schema::table('metodologias', fn (Blueprint $t) => $t->renameColumn('nome', 'descricao'));
        Schema::table('papeis', fn (Blueprint $t) => $t->renameColumn('nome', 'descricao'));
        Schema::table('etapas', fn (Blueprint $t) => $t->renameColumn('nome', 'descricao'));

        // nome → titulo (tables that already have descricao)
        Schema::table('projetos', fn (Blueprint $t) => $t->renameColumn('nome', 'titulo'));
        Schema::table('tarefas', fn (Blueprint $t) => $t->renameColumn('nome', 'titulo'));
    }

    public function down(): void
    {
        Schema::table('status', fn (Blueprint $t) => $t->renameColumn('descricao', 'nome'));
        Schema::table('metodologias', fn (Blueprint $t) => $t->renameColumn('descricao', 'nome'));
        Schema::table('papeis', fn (Blueprint $t) => $t->renameColumn('descricao', 'nome'));
        Schema::table('etapas', fn (Blueprint $t) => $t->renameColumn('descricao', 'nome'));
        Schema::table('projetos', fn (Blueprint $t) => $t->renameColumn('titulo', 'nome'));
        Schema::table('tarefas', fn (Blueprint $t) => $t->renameColumn('titulo', 'nome'));
    }
};
