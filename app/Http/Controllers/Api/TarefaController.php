<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Tarefa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class TarefaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $tarefas = QueryBuilder::for(Tarefa::class)
            ->allowedIncludes(['projeto', 'status', 'user', 'comentarios'])
            ->allowedFilters([
                AllowedFilter::partial('nome'),
                AllowedFilter::exact('projeto_id'),
                AllowedFilter::exact('status_id'),
                AllowedFilter::exact('user_id'),
            ])
            ->allowedSorts(['id', 'nome', 'data_inicio', 'data_vencimento'])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return response()->json($tarefas);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'projeto_id' => 'required|exists:projetos,id',
            'status_id' => 'required|exists:status,id',
            'user_id' => 'required|exists:users,id',
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date',
            'data_vencimento' => 'nullable|date',
        ]);

        $tarefa = Tarefa::create($validated);
        return response()->json($tarefa, 201);
    }

    public function show(Tarefa $tarefa): JsonResponse
    {
        $tarefa->load(['projeto', 'status', 'user', 'comentarios']);
        return response()->json($tarefa);
    }

    public function update(Request $request, Tarefa $tarefa): JsonResponse
    {
        $validated = $request->validate([
            'projeto_id' => 'sometimes|exists:projetos,id',
            'status_id' => 'sometimes|exists:status,id',
            'user_id' => 'sometimes|exists:users,id',
            'nome' => 'sometimes|string|max:255',
            'descricao' => 'nullable|string',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date',
            'data_vencimento' => 'nullable|date',
        ]);

        $tarefa->update($validated);
        return response()->json($tarefa);
    }

    public function destroy(Tarefa $tarefa): JsonResponse
    {
        $tarefa->delete();
        return response()->json(null, 204);
    }
}
