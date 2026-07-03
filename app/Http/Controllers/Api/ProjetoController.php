<?php

namespace App\Http\Controllers\Api;

use App\CustomFilters\DateFilter;
use App\CustomSorts\SortByMetodologiaDescricao;
use App\CustomSorts\SortByStatusDescricao;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProjetoIndexRequest;
use App\Http\Requests\ProjetoStoreRequest;
use App\Http\Requests\ProjetoUpdateRequest;
use App\Http\Resources\ProjetoResource;
use App\Models\Projeto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class ProjetoController extends Controller
{
    public function index(ProjetoIndexRequest $request): JsonResponse
    {
        Gate::authorize('projetos.list');

        $projetos = QueryBuilder::for(Projeto::query()->forSelectedProjeto())
            ->with(['metodologia', 'status'])
            ->withCount('tarefas')
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('titulo'),
                AllowedFilter::custom('data_inicio', new DateFilter),
                AllowedFilter::custom('data_fim', new DateFilter),
                AllowedFilter::custom('data_vencimento', new DateFilter),
                AllowedFilter::callback(
                    'metodologia',
                    fn ($query, $value) => $query->whereHas(
                        'metodologia',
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
                'id', 'titulo', 'data_inicio', 'data_fim',
                AllowedSort::custom('metodologia', new SortByMetodologiaDescricao),
                AllowedSort::custom('status', new SortByStatusDescricao),
            ])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return ProjetoResource::collection($projetos)->response();
    }

    public function store(ProjetoStoreRequest $request): JsonResponse
    {
        Gate::authorize('projetos.create');

        $projeto = (new Projeto)->createProjeto($request);
        $projeto->load(['metodologia', 'status']);

        return (new ProjetoResource($projeto))->response()->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        Gate::authorize('projetos.show');

        $projeto = Projeto::query()->forSelectedProjeto()->with(['metodologia', 'status'])->findOrFail($id);

        return (new ProjetoResource($projeto))->response();
    }

    public function update(ProjetoUpdateRequest $request, int $id): JsonResponse
    {
        Gate::authorize('projetos.update');

        $projeto = Projeto::query()->forSelectedProjeto()->findOrFail($id);
        $projeto->updateProjeto($request);
        $projeto->load(['metodologia', 'status']);

        return (new ProjetoResource($projeto))->response();
    }

    public function destroy(int $id): Response
    {
        Gate::authorize('projetos.delete');

        $projeto = Projeto::query()->forSelectedProjeto()->findOrFail($id);
        $projeto->delete();

        return response()->noContent();
    }
}
