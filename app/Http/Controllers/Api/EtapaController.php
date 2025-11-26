<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Etapa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class EtapaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $etapas = QueryBuilder::for(Etapa::class)
            ->allowedIncludes(['metodologia'])
            ->allowedFilters([
                AllowedFilter::partial('nome'),
                AllowedFilter::exact('metodologia_id'),
            ])
            ->allowedSorts(['id', 'nome', 'data_inicio'])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return response()->json($etapas);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
            'metodologia_id' => 'required|exists:metodologias,id',
            'duracao' => 'nullable|integer',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date',
        ]);

        $etapa = Etapa::create($validated);
        return response()->json($etapa, 201);
    }

    public function show(Etapa $etapa): JsonResponse
    {
        $etapa->load('metodologia');
        return response()->json($etapa);
    }

    public function update(Request $request, Etapa $etapa): JsonResponse
    {
        $validated = $request->validate([
            'nome' => 'sometimes|string|max:255',
            'metodologia_id' => 'sometimes|exists:metodologias,id',
            'duracao' => 'nullable|integer',
            'data_inicio' => 'nullable|date',
            'data_fim' => 'nullable|date',
        ]);

        $etapa->update($validated);
        return response()->json($etapa);
    }

    public function destroy(Etapa $etapa): JsonResponse
    {
        $etapa->delete();
        return response()->json(null, 204);
    }
}
