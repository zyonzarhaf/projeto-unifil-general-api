<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTarefaRequest;
use App\Http\Requests\UpdateTarefaRequest;
use App\Http\Resources\TarefaResource;
use App\Models\Tarefa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use App\CustomSorts\SortByProjetoTitulo;
use App\CustomSorts\SortByStatusDescricao;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class TarefaController extends Controller
{
    public function index(): JsonResponse
    {
        $tarefas = QueryBuilder::for(Tarefa::class)
            ->allowedFilters([
                AllowedFilter::partial('titulo'),
                AllowedFilter::exact('projeto_id'),
                AllowedFilter::exact('status_id'),
                AllowedFilter::exact('user_id'),
                AllowedFilter::exact('etapa_id'),
                AllowedFilter::partial('projeto.titulo'),
                AllowedFilter::partial('status.descricao'),
            ])
            ->allowedSorts(['id', 'titulo', 'data_inicio', 'data_vencimento', AllowedSort::custom('projeto.titulo', new SortByProjetoTitulo), AllowedSort::custom('status.descricao', new SortByStatusDescricao)])
            ->defaultSort('id')
            ->with(['projeto', 'status', 'user'])
            ->paginate(request()->input('per_page', 15))
            ->appends(request()->query());

        return TarefaResource::collection($tarefas)->response();
    }

    public function store(StoreTarefaRequest $request): JsonResponse
    {
        $tarefa = Tarefa::create($request->validated());

        return (new TarefaResource($tarefa))->response()->setStatusCode(201);
    }

    public function show(Tarefa $tarefa): JsonResponse
    {
        $tarefa->load(['etapa', 'status', 'user', 'comentarios' => fn ($q) => $q->withTrashed()->whereNull('parent_id')->with(['replies', 'user'])]);

        return (new TarefaResource($tarefa))->response();
    }

    public function update(UpdateTarefaRequest $request, Tarefa $tarefa): JsonResponse
    {
        $tarefa->update($request->validated());

        return (new TarefaResource($tarefa))->response();
    }

    public function destroy(Tarefa $tarefa): Response
    {
        $tarefa->delete();

        return response()->noContent();
    }
}
