<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * O canvas passa a pertencer ao projeto. Os canvas das metodologias são descartados
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projetos', function (Blueprint $table) {
            $table->jsonb('canvas_state')->nullable();
        });

        Schema::table('metodologias', function (Blueprint $table) {
            $table->dropColumn('canvas_state');
        });
    }

    // Os canvas descartados no up não voltam
    public function down(): void
    {
        Schema::table('metodologias', function (Blueprint $table) {
            $table->jsonb('canvas_state')->nullable();
        });

        Schema::table('projetos', function (Blueprint $table) {
            $table->dropColumn('canvas_state');
        });
    }
};
