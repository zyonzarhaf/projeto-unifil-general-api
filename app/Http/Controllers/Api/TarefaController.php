<?php

namespace App\Http\Controllers\Api;

use App\CustomFilters\DateFilter;
use App\CustomSorts\SortByEtapaDescricao;
use App\CustomSorts\SortByStatusDescricao;
use App\Http\Controllers\Controller;
use App\Http\Requests\TarefaIndexRequest;
use App\Http\Requests\TarefaStoreRequest;
use App\Http\Requests\TarefaUpdateRequest;
use App\Http\Resources\TarefaResource;
use App\Models\Tarefa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class TarefaController extends Controller
{
    public function index(TarefaIndexRequest $request): JsonResponse
    {
        Gate::authorize('tarefas.listar');

        $tarefas = QueryBuilder::for(Tarefa::query()->forSelectedProjeto())
            ->with(['projeto', 'etapa', 'status', 'usuario'])
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('titulo'),
                AllowedFilter::exact('status_id'),
                AllowedFilter::exact('usuario_id'),
                AllowedFilter::exact('etapa_id'),
                AllowedFilter::custom('data_inicio', new DateFilter),
                AllowedFilter::custom('data_fim', new DateFilter),
                AllowedFilter::callback(
                    'etapa',
                    fn ($query, $value) => $query->whereHas(
                        'etapa',
                        fn ($q) => $q->whereRaw('LOWER(descricao) LIKE ?', ['%'.mb_strtolower($value).'%'])
                    )
                ),
                AllowedFilter::callback(
                    'status',
                    fn ($query, $value) => $query->whereHas(
                        'status',
                        fn ($q) => $q->whereRaw('LOWER(descricao) LIKE ?', ['%'.mb_strtolower($value).'%'])
                    )
                ),
            ])
            ->allowedSorts([
                'id', 'titulo', 'data_inicio', 'data_fim', 'prioridade', 'horas_gastas',
                AllowedSort::custom('etapa', new SortByEtapaDescricao),
                AllowedSort::custom('status', new SortByStatusDescricao),
            ])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return TarefaResource::collection($tarefas)->response();
    }

    public function store(TarefaStoreRequest $request): JsonResponse
    {
        Gate::authorize('tarefas.criar');

        $tarefa = (new Tarefa)->createTarefa($request);
        $tarefa->load(['projeto', 'etapa', 'status', 'usuario']);

        return (new TarefaResource($tarefa))->response()->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        Gate::authorize('tarefas.visualizar');

        $tarefa = Tarefa::query()->forSelectedProjeto()->with(['projeto', 'etapa', 'status', 'usuario'])->findOrFail($id);

        return (new TarefaResource($tarefa))->response();
    }

    public function update(TarefaUpdateRequest $request, int $id): JsonResponse
    {
        Gate::authorize('tarefas.atualizar');

        $tarefa = Tarefa::query()->forSelectedProjeto()->findOrFail($id);
        $tarefa->updateTarefa($request);
        $tarefa->load(['projeto', 'etapa', 'status', 'usuario']);

        return (new TarefaResource($tarefa))->response();
    }

    public function destroy(int $id): Response
    {
        Gate::authorize('tarefas.excluir');

        $tarefa = Tarefa::query()->forSelectedProjeto()->findOrFail($id);
        $tarefa->delete();

        return response()->noContent();
    }
}
