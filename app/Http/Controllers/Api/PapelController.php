<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Papel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class PapelController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $papeis = QueryBuilder::for(Papel::class)
            ->allowedFilters(['nome'])
            ->allowedSorts(['id', 'nome'])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return response()->json($papeis);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $papel = Papel::create($validated);
        return response()->json($papel, 201);
    }

    public function show(Papel $papel): JsonResponse
    {
        return response()->json($papel);
    }

    public function update(Request $request, Papel $papel): JsonResponse
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $papel->update($validated);
        return response()->json($papel);
    }

    public function destroy(Papel $papel): JsonResponse
    {
        $papel->delete();
        return response()->json(null, 204);
    }
}
