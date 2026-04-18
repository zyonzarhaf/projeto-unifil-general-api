<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreComentarioRequest;
use App\Http\Requests\UpdateComentarioRequest;
use App\Http\Resources\ComentarioResource;
use App\Models\Comentario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ComentarioController extends Controller
{
    public function index(): JsonResponse
    {
        $comentarios = QueryBuilder::for(Comentario::class)
            ->allowedFilters([
                AllowedFilter::exact('tarefa_id'),
                AllowedFilter::exact('user_id'),
            ])
            ->allowedSorts(['id', 'conteudo', 'created_at'])
            ->defaultSort('-created_at')
            ->paginate(request()->input('per_page', 15))
            ->appends(request()->query());

        return ComentarioResource::collection($comentarios)->response();
    }

    public function store(StoreComentarioRequest $request): JsonResponse
    {
        $comentario = Comentario::create($request->validated());

        return (new ComentarioResource($comentario))->response()->setStatusCode(201);
    }

    public function show(Comentario $comentario): JsonResponse
    {
        return (new ComentarioResource($comentario))->response();
    }

    public function update(UpdateComentarioRequest $request, Comentario $comentario): JsonResponse
    {
        $comentario->update($request->validated());

        return (new ComentarioResource($comentario))->response();
    }

    public function destroy(Comentario $comentario): Response
    {
        $comentario->delete();

        return response()->noContent();
    }
}
