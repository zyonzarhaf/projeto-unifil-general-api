<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/*
 * Comentários criados antes do projeto_id (e os do seeder) ficaram com ele nulo.
 * O projeto do comentário é sempre o da tarefa
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('comentarios')
            ->whereNull('projeto_id')
            ->update([
                'projeto_id' => DB::raw('(SELECT tarefas.projeto_id FROM tarefas WHERE tarefas.id = comentarios.tarefa_id)'),
            ]);
    }

    // Sem volta: não há como saber quais linhas estavam nulas
    public function down(): void {}
};
