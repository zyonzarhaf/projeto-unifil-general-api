<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProjetoRequest;
use App\Http\Requests\UpdateProjetoRequest;
use App\Http\Resources\ProjetoResource;
use App\Models\Projeto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use App\CustomSorts\SortByMetodologiaDescricao;
use App\CustomSorts\SortByStatusDescricao;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class ProjetoController extends Controller
{
    public function index(): JsonResponse
    {
        $projetos = QueryBuilder::for(Projeto::class)
            ->allowedFilters([
                AllowedFilter::partial('titulo'),
                AllowedFilter::exact('metodologia_id'),
                AllowedFilter::exact('status_id'),
                AllowedFilter::partial('status.descricao'),
                AllowedFilter::partial('metodologia.descricao'),
            ])
            ->allowedSorts(['id', 'titulo', 'data_inicio', 'data_vencimento', AllowedSort::custom('status.descricao', new SortByStatusDescricao), AllowedSort::custom('metodologia.descricao', new SortByMetodologiaDescricao)])
            ->defaultSort('id')
            ->with(['metodologia.etapas', 'status'])
            ->withCount('tarefas')
            ->paginate(request()->input('per_page', 15))
            ->appends(request()->query());

        return ProjetoResource::collection($projetos)->response();
    }

    public function store(StoreProjetoRequest $request): JsonResponse
    {
        $projeto = Projeto::create($request->validated());

        return (new ProjetoResource($projeto))->response()->setStatusCode(201);
    }

    public function show(Projeto $projeto): JsonResponse
    {
        $projeto->load(['metodologia.etapas', 'status', 'usuarios', 'tarefas.status', 'tarefas.etapa']);

        return (new ProjetoResource($projeto))->response();
    }

    public function update(UpdateProjetoRequest $request, Projeto $projeto): JsonResponse
    {
        $projeto->update($request->validated());

        return (new ProjetoResource($projeto))->response();
    }

    public function destroy(Projeto $projeto): Response
    {
        $projeto->delete();

        return response()->noContent();
    }
}
