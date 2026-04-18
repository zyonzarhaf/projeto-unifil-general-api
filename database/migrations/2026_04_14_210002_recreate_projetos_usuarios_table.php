<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('projetos_users');

        Schema::create('projetos_usuarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('projeto_id')->constrained('projetos')->onDelete('cascade');
            $table->foreignId('usuario_id')->constrained('usuarios')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['projeto_id', 'usuario_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projetos_usuarios');

        Schema::create('projetos_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('projeto_id')->constrained('projetos')->onDelete('cascade');
            $table->foreignId('papel_id')->constrained('papeis')->onDelete('restrict');
            $table->timestamps();
        });
    }
};
