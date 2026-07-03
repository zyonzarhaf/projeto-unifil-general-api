<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CanvasController;
use App\Http\Controllers\Api\ComentarioController;
use App\Http\Controllers\Api\CsrfCookieController;
use App\Http\Controllers\Api\EtapaController;
use App\Http\Controllers\Api\MetodologiaController;
use App\Http\Controllers\Api\OrganizacaoCtxController;
use App\Http\Controllers\Api\PapelController;
use App\Http\Controllers\Api\PerfilController;
use App\Http\Controllers\Api\ProjetoCtxController;
use App\Http\Controllers\Api\ProjetoController;
use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\Api\TarefaController;
use App\Http\Controllers\Api\UsuarioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Health check
|--------------------------------------------------------------------------
*/

Route::get('/', fn () => response()->json([
    'status' => 'ok',
    'timestamp' => now()->toISOString(),
    'service' => 'Projeto UniFil API',
]));

/*
|--------------------------------------------------------------------------
| Public (sem autenticação)
|--------------------------------------------------------------------------
*/

Route::get('csrf-cookie', CsrfCookieController::class);

Route::controller(AuthController::class)->group(function () {
    Route::post('login', 'login')->middleware('throttle:5,1');
    Route::post('forgot-password', 'forgotPassword')->middleware('throttle:3,1');
    Route::post('reset-password', 'resetPassword')->middleware('throttle:3,1');
});

/*
|--------------------------------------------------------------------------
| Autenticado (contexto resolvido, mas não obrigatório)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:api', 'resolve.organizacao', 'resolve.projeto'])->group(function () {

    // Sessão
    Route::controller(AuthController::class)->group(function () {
        Route::get('me', 'me');
        Route::post('logout', 'logout');
        Route::post('refresh', 'refresh');
    });

    // Perfil
    Route::get('perfil', [PerfilController::class, 'show']);
    Route::put('perfil', [PerfilController::class, 'update']);

    // Contexto de organização
    Route::get('organizacao-context', [OrganizacaoCtxController::class, 'index']);
    Route::post('organizacao-context', [OrganizacaoCtxController::class, 'switch']);
});

/*
|--------------------------------------------------------------------------
| Requer organização (parâmetros globais + contexto de projeto)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:api', 'resolve.organizacao', 'resolve.projeto', 'require.organizacao'])->group(function () {

    // Contexto de projeto
    Route::get('projeto-context', [ProjetoCtxController::class, 'index']);
    Route::post('projeto-context', [ProjetoCtxController::class, 'switch']);

    // Projetos
    Route::apiResource('projetos', ProjetoController::class)
        ->parameters(['projetos' => 'projeto']);

    // Metodologias
    Route::apiResource('metodologias', MetodologiaController::class)
        ->parameters(['metodologias' => 'metodologia']);

    // Canvas da metodologia
    Route::get('metodologias/{metodologia}/canvas', [CanvasController::class, 'show']);
    Route::put('metodologias/{metodologia}/canvas', [CanvasController::class, 'update']);

    // Etapas
    Route::apiResource('etapas', EtapaController::class)
        ->parameters(['etapas' => 'etapa']);
});

/*
|--------------------------------------------------------------------------
| Requer organização + projeto (operações do projeto)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:api', 'resolve.organizacao', 'resolve.projeto', 'require.organizacao', 'require.projeto'])->group(function () {

    // Usuários
    Route::apiResource('usuarios', UsuarioController::class)
        ->parameters(['usuarios' => 'usuario']);

    // Tarefas
    Route::apiResource('tarefas', TarefaController::class)
        ->parameters(['tarefas' => 'tarefa']);

    // Comentários
    Route::apiResource('comentarios', ComentarioController::class)
        ->parameters(['comentarios' => 'comentario']);

    // Status
    Route::apiResource('status', StatusController::class);

    // Papéis
    Route::apiResource('papeis', PapelController::class)
        ->parameters(['papeis' => 'papel']);
});
