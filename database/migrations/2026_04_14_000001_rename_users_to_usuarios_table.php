<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::rename('users', 'usuarios');

        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->string('nome')->after('id');
            $table->string('sobrenome')->after('nome');
            $table->string('usuario')->after('sobrenome');
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropColumn(['nome', 'sobrenome', 'usuario']);
            $table->string('name')->after('id');
        });

        Schema::rename('usuarios', 'users');
    }
};
