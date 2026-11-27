<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Os requests e o front tratam o responsável como opcional; a coluna era
 * obrigatória e criar tarefa sem responsável dava 500
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tarefas', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_id')->nullable()->change();
        });
    }

    // Falha se houver tarefa sem responsável
    public function down(): void
    {
        Schema::table('tarefas', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_id')->nullable(false)->change();
        });
    }
};
