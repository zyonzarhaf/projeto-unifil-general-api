<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ComentarioController;
use App\Http\Controllers\Api\EtapaController;
use App\Http\Controllers\Api\MetodologiaController;
use App\Http\Controllers\Api\PapelController;
use App\Http\Controllers\Api\ProjetoController;
use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\Api\TarefaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'message' => 'API is running',
        'version' => '1.0.0',
    ]);
});

// Auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Status routes
    Route::apiResource('status', StatusController::class);

    // Metodologias routes
    Route::apiResource('metodologias', MetodologiaController::class);

    // Papeis routes
    Route::apiResource('papeis', PapelController::class);

    // Etapas routes
    Route::apiResource('etapas', EtapaController::class);

    // Projetos routes
    Route::apiResource('projetos', ProjetoController::class);

    // Tarefas routes
    Route::apiResource('tarefas', TarefaController::class);

    // Comentarios routes
    Route::apiResource('comentarios', ComentarioController::class);
});
