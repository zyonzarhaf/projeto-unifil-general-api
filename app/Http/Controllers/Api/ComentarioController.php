<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comentario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ComentarioController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $comentarios = QueryBuilder::for(Comentario::class)
            ->allowedIncludes(['tarefa', 'user'])
            ->allowedFilters([
                AllowedFilter::exact('tarefa_id'),
                AllowedFilter::exact('user_id'),
            ])
            ->allowedSorts(['id', 'created_at'])
            ->defaultSort('-created_at')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return response()->json($comentarios);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tarefa_id' => 'required|exists:tarefas,id',
            'user_id' => 'required|exists:users,id',
            'conteudo' => 'required|string',
        ]);

        $comentario = Comentario::create($validated);
        return response()->json($comentario, 201);
    }

    public function show(Comentario $comentario): JsonResponse
    {
        $comentario->load(['tarefa', 'user']);
        return response()->json($comentario);
    }

    public function update(Request $request, Comentario $comentario): JsonResponse
    {
        $validated = $request->validate([
            'conteudo' => 'required|string',
        ]);

        $comentario->update($validated);
        return response()->json($comentario);
    }

    public function destroy(Comentario $comentario): JsonResponse
    {
        $comentario->delete();
        return response()->json(null, 204);
    }
}
