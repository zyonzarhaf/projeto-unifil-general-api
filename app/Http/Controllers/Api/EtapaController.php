<?php

namespace App\Http\Controllers\Api;

use App\CustomSorts\SortByEtapaMetodologiaDescricao;
use App\Http\Controllers\Controller;
use App\Http\Requests\EtapaIndexRequest;
use App\Http\Requests\EtapaStoreRequest;
use App\Http\Requests\EtapaUpdateRequest;
use App\Http\Resources\EtapaResource;
use App\Models\Etapa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class EtapaController extends Controller
{
    public function index(EtapaIndexRequest $request): JsonResponse
    {
        Gate::authorize('etapas.listar');

        $etapas = QueryBuilder::for(Etapa::query())
            ->with(['metodologia'])
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('descricao'),
                AllowedFilter::exact('metodologia_id'),
                AllowedFilter::exact('ordem'),
                AllowedFilter::exact('duracao'),
                AllowedFilter::callback(
                    'metodologia.descricao',
                    fn ($query, $value) => $query->whereHas(
                        'metodologia',
                        fn ($q) => $q->whereRaw('LOWER(descricao) LIKE ?', ['%'.mb_strtolower($value).'%'])
                    )
                ),
            ])
            ->allowedSorts([
                'id', 'descricao', 'ordem', 'duracao', 'metodologia_id',
                AllowedSort::custom('metodologia_descricao', new SortByEtapaMetodologiaDescricao),
            ])
            ->defaultSort('ordem')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return EtapaResource::collection($etapas)->response();
    }

    public function store(EtapaStoreRequest $request): JsonResponse
    {
        Gate::authorize('etapas.criar');

        $etapa = (new Etapa)->createEtapa($request);
        $etapa->load(['metodologia']);

        return (new EtapaResource($etapa))->response()->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        Gate::authorize('etapas.visualizar');

        $etapa = Etapa::query()->with(['metodologia'])->findOrFail($id);

        return (new EtapaResource($etapa))->response();
    }

    public function update(EtapaUpdateRequest $request, int $id): JsonResponse
    {
        Gate::authorize('etapas.atualizar');

        $etapa = Etapa::query()->findOrFail($id);
        $etapa->updateEtapa($request);
        $etapa->load(['metodologia']);

        return (new EtapaResource($etapa))->response();
    }

    public function destroy(int $id): Response
    {
        Gate::authorize('etapas.excluir');

        $etapa = Etapa::query()->findOrFail($id);
        $etapa->delete();

        return response()->noContent();
    }
}
