<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Metodologia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class MetodologiaController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $metodologias = QueryBuilder::for(Metodologia::class)
            ->allowedFilters(['nome'])
            ->allowedSorts(['id', 'nome'])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return response()->json($metodologias);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $metodologia = Metodologia::create($validated);
        return response()->json($metodologia, 201);
    }

    public function show(Metodologia $metodologia): JsonResponse
    {
        return response()->json($metodologia);
    }

    public function update(Request $request, Metodologia $metodologia): JsonResponse
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $metodologia->update($validated);
        return response()->json($metodologia);
    }

    public function destroy(Metodologia $metodologia): JsonResponse
    {
        $metodologia->delete();
        return response()->json(null, 204);
    }
}
