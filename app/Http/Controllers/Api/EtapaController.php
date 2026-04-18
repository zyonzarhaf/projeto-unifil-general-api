<?php

namespace App\Http\Controllers\Api;

use App\CustomSorts\SortByMetodologiaDescricao;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEtapaRequest;
use App\Http\Requests\UpdateEtapaRequest;
use App\Http\Resources\EtapaResource;
use App\Models\Etapa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedSort;
use Spatie\QueryBuilder\QueryBuilder;

class EtapaController extends Controller
{
    public function index(): JsonResponse
    {
        $etapas = QueryBuilder::for(Etapa::class)
            ->allowedFilters([
                AllowedFilter::partial('descricao'),
                AllowedFilter::exact('metodologia_id'),
                AllowedFilter::partial('metodologia.descricao'),
                AllowedFilter::exact('ordem'),
            ])
            ->allowedSorts(['id', 'descricao', 'data_inicio', 'ordem', 'duracao', AllowedSort::custom('metodologia.descricao', new SortByMetodologiaDescricao)])
            ->defaultSort('ordem')
            ->with('metodologia')
            ->paginate(request()->input('per_page', 15))
            ->appends(request()->query());

        return EtapaResource::collection($etapas)->response();
    }

    public function store(StoreEtapaRequest $request): JsonResponse
    {
        $etapa = Etapa::create($request->validated());

        return (new EtapaResource($etapa))->response()->setStatusCode(201);
    }

    public function show(Etapa $etapa): JsonResponse
    {
        return (new EtapaResource($etapa))->response();
    }

    public function update(UpdateEtapaRequest $request, Etapa $etapa): JsonResponse
    {
        $etapa->update($request->validated());

        return (new EtapaResource($etapa))->response();
    }

    public function destroy(Etapa $etapa): Response
    {
        $etapa->delete();

        return response()->noContent();
    }
}
