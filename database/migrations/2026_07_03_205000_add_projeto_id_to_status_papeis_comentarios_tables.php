<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $tables = ['status', 'papeis', 'comentarios'];

        foreach ($tables as $tableName) {
            if (! Schema::hasColumn($tableName, 'projeto_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->foreignId('projeto_id')->nullable()->after('organizacao_id')
                        ->constrained('projetos')->onDelete('cascade');
                });
            }
        }
    }

    public function down(): void
    {
        $tables = ['status', 'papeis', 'comentarios'];

        foreach ($tables as $tableName) {
            if (Schema::hasColumn($tableName, 'projeto_id')) {
                Schema::table($tableName, function (Blueprint $table) {
                    $table->dropForeign(['projeto_id']);
                    $table->dropColumn('projeto_id');
                });
            }
        }
    }
};
