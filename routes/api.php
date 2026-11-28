<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CanvasController;
use App\Http\Controllers\Api\ComentarioController;
use App\Http\Controllers\Api\CsrfCookieController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EtapaController;
use App\Http\Controllers\Api\MetodologiaController;
use App\Http\Controllers\Api\OrganizacaoController;
use App\Http\Controllers\Api\PapelController;
use App\Http\Controllers\Api\ProjetoController;
use App\Http\Controllers\Api\SessaoController;
use App\Http\Controllers\Api\StatusController;
use App\Http\Controllers\Api\TarefaController;
use App\Http\Controllers\Api\UsuarioController;
use Illuminate\Support\Facades\Route;

// Ids só numéricos: os controllers recebem int $id (id não numérico → 404, não TypeError)
Route::patterns(array_fill_keys(
    ['organizacao', 'usuario', 'projeto', 'metodologia', 'etapa', 'tarefa', 'comentario', 'status', 'papel'],
    '[0-9]+',
));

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
        Route::post('logout', 'logout');
        Route::post('refresh', 'refresh');
    });

    // Organizações (backoffice: super-administrador, sem organização na sessão)
    Route::apiResource('organizacoes', OrganizacaoController::class)
        ->parameters(['organizacoes' => 'organizacao']);

    // Usuários: super-administrador em todas as organizações, administrador na da
    // sessão; qualquer um vê e edita a si mesmo
    Route::apiResource('usuarios', UsuarioController::class)
        ->parameters(['usuarios' => 'usuario']);

    // Organização e projeto da sessão
    Route::controller(SessaoController::class)->prefix('sessao')->group(function () {
        Route::get('organizacao', 'index');
        Route::get('projeto', 'index');
        Route::post('organizacao', 'store');
        Route::post('projeto', 'store');
    });
});

/*
|--------------------------------------------------------------------------
| Requer organização (parâmetros globais + contexto de projeto)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:api', 'resolve.organizacao', 'resolve.projeto', 'require.organizacao'])->group(function () {

    // Projetos
    Route::apiResource('projetos', ProjetoController::class)
        ->parameters(['projetos' => 'projeto']);

    // Metodologias
    Route::apiResource('metodologias', MetodologiaController::class)
        ->parameters(['metodologias' => 'metodologia']);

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

    // Dashboard
    Route::get('dashboard', DashboardController::class);

    // Canvas do projeto da sessão
    Route::get('canvas', [CanvasController::class, 'show']);
    Route::put('canvas', [CanvasController::class, 'update']);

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
