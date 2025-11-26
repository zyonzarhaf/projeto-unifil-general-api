<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Projeto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ProjetoController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $projetos = QueryBuilder::for(Projeto::class)
            ->allowedIncludes(['metodologia', 'status', 'tarefas', 'users'])
            ->allowedFilters([
                AllowedFilter::partial('nome'),
                AllowedFilter::exact('metodologia_id'),
                AllowedFilter::exact('status_id'),
            ])
            ->allowedSorts(['id', 'nome', 'data_inicio', 'data_vencimento'])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return response()->json($projetos);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'metodologia_id' => 'required|exists:metodologias,id',
            'status_id' => 'required|exists:status,id',
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date',
            'data_vencimento' => 'nullable|date',
        ]);

        $projeto = Projeto::create($validated);
        return response()->json($projeto, 201);
    }

    public function show(Projeto $projeto): JsonResponse
    {
        $projeto->load(['metodologia', 'status', 'tarefas', 'users']);
        return response()->json($projeto);
    }

    public function update(Request $request, Projeto $projeto): JsonResponse
    {
        $validated = $request->validate([
            'metodologia_id' => 'sometimes|exists:metodologias,id',
            'status_id' => 'sometimes|exists:status,id',
            'nome' => 'sometimes|string|max:255',
            'descricao' => 'nullable|string',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date',
            'data_vencimento' => 'nullable|date',
        ]);

        $projeto->update($validated);
        return response()->json($projeto);
    }

    public function destroy(Projeto $projeto): JsonResponse
    {
        $projeto->delete();
        return response()->json(null, 204);
    }
}
