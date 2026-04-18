<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ComentarioController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EtapaController;
use App\Http\Controllers\Api\MetodologiaController;
use App\Http\Controllers\Api\PapelController;
use App\Http\Controllers\Api\ProjetoController;
use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\Api\TarefaController;
use App\Http\Controllers\Api\TenantContextController;
use App\Http\Controllers\Api\ProjetoUsuarioController;
use App\Http\Controllers\Api\TenantUsuarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toISOString(),
        'service' => 'Projeto UniFil API',
    ]);
});

// Public routes
Route::get('csrf-cookie', [AuthController::class, 'csrfCookie']);
Route::post('login', [AuthController::class, 'login']);
Route::post('register', [AuthController::class, 'register']);

// Authenticated routes (no tenant required)
Route::middleware(['auth:api'])->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);

    Route::get('tenant-context', [TenantContextController::class, 'index']);
    Route::post('tenant-context', [TenantContextController::class, 'switch']);
});

// Tenant-scoped routes
Route::middleware(['auth:api', 'tenant.context'])->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index']);
    Route::get('tenant-usuarios', [TenantUsuarioController::class, 'index']);
    Route::get('tenant-usuarios/{usuario}', [TenantUsuarioController::class, 'show']);
    Route::post('tenant-usuarios', [TenantUsuarioController::class, 'store']);
    Route::put('tenant-usuarios/{usuario}', [TenantUsuarioController::class, 'update']);
    Route::delete('tenant-usuarios/{usuario}', [TenantUsuarioController::class, 'destroy']);
    Route::get('projetos/{projeto}/usuarios', [ProjetoUsuarioController::class, 'index']);
    Route::post('projetos/{projeto}/usuarios', [ProjetoUsuarioController::class, 'store']);
    Route::delete('projetos/{projeto}/usuarios/{usuario}', [ProjetoUsuarioController::class, 'destroy']);

    Route::apiResource('status', StatusController::class);
    Route::apiResource('metodologias', MetodologiaController::class);
    Route::apiResource('papeis', PapelController::class)->parameters(['papeis' => 'papel']);
    Route::apiResource('etapas', EtapaController::class);
    Route::apiResource('projetos', ProjetoController::class);
    Route::apiResource('tarefas', TarefaController::class);
    Route::apiResource('comentarios', ComentarioController::class);
});
