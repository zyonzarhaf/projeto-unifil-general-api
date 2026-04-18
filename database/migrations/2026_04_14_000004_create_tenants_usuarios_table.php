<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tenants_usuarios', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('tenant_id');
            $table->unsignedBigInteger('usuario_id');
            $table->string('role')->default('member');
            $table->timestamps();

            $table->index('tenant_id');
            $table->index('usuario_id');
            $table->unique(['tenant_id', 'usuario_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenants_usuarios');
    }
};
