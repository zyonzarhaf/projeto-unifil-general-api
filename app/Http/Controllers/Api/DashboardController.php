<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use App\Models\Projeto;
use App\Models\Tarefa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    public function __invoke(): JsonResponse
    {
        Gate::authorize('tarefas.listar');

        $tarefas = fn () => Tarefa::query()->forSelectedProjeto();

        // Status são livres por organização: agrupa pela descrição dos status padrão
        $tarefasComStatus = fn (string $descricao) => $tarefas()->whereHas(
            'status',
            fn (Builder $q) => $q->whereRaw('LOWER(descricao) LIKE ?', [$descricao])
        )->count();

        $recentes = $tarefas()
            ->with(['status', 'projeto'])
            ->latest()
            ->limit(5)
            ->get();

        // Corpo sem "data": o front lê stats/recent_tarefas direto da resposta
        return response()->json([
            'stats' => [
                'projetos' => Projeto::query()->count(),
                'tarefas' => $tarefas()->count(),
                'tarefas_pendentes' => $tarefasComStatus('pendente'),
                'tarefas_em_andamento' => $tarefasComStatus('em andamento'),
                'tarefas_concluidas' => $tarefasComStatus('conclu%'),
                // Soma das horas gastas nas tarefas do projeto (tarefa sem horas conta 0)
                'horas_gastas' => round((float) $tarefas()->sum('horas_gastas'), 2),
                'comentarios' => Comentario::query()->forSelectedProjeto()->count(),
                'membros' => Projeto::query()->findOrFail(app('current_projeto_id'))->usuarios()->count(),
            ],
            'recent_tarefas' => $recentes->map(fn (Tarefa $tarefa) => [
                'id' => $tarefa->id,
                'titulo' => $tarefa->titulo,
                'status' => $tarefa->status?->descricao,
                'projeto' => $tarefa->projeto?->titulo,
                'created_at' => $tarefa->created_at?->toISOString(),
            ]),
        ]);
    }
}
