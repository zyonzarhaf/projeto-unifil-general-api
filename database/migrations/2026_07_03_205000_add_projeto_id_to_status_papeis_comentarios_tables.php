<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('status', function (Blueprint $table) {
            $table->foreignId('projeto_id')->nullable()->after('organizacao_id')
                ->constrained('projetos')->onDelete('cascade');
        });

        Schema::table('papeis', function (Blueprint $table) {
            $table->foreignId('projeto_id')->nullable()->after('organizacao_id')
                ->constrained('projetos')->onDelete('cascade');
        });

        Schema::table('comentarios', function (Blueprint $table) {
            $table->foreignId('projeto_id')->nullable()->after('organizacao_id')
                ->constrained('projetos')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('status', function (Blueprint $table) {
            $table->dropForeign(['projeto_id']);
            $table->dropColumn('projeto_id');
        });

        Schema::table('papeis', function (Blueprint $table) {
            $table->dropForeign(['projeto_id']);
            $table->dropColumn('projeto_id');
        });

        Schema::table('comentarios', function (Blueprint $table) {
            $table->dropForeign(['projeto_id']);
            $table->dropColumn('projeto_id');
        });
    }
};
