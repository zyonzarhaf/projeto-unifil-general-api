<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Entidades vinculadas a nós do canvas de cada projeto. Derivada de
 * projetos.canvas_state, sincronizada a cada save: impede excluir entidade
 * referenciada e diz quais canvas avisar quando uma entidade muda
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('canvas_vinculos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('projeto_id')->constrained('projetos')->cascadeOnDelete();
            $table->string('entity_type', 30);
            $table->unsignedBigInteger('entity_id');

            $table->unique(['projeto_id', 'entity_type', 'entity_id']);
            $table->index(['entity_type', 'entity_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('canvas_vinculos');
    }
};
