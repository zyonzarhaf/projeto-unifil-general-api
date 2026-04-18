<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMetodologiaRequest;
use App\Http\Requests\UpdateMetodologiaRequest;
use App\Http\Resources\MetodologiaResource;
use App\Models\Metodologia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Spatie\QueryBuilder\QueryBuilder;

class MetodologiaController extends Controller
{
    public function index(): JsonResponse
    {
        $metodologias = QueryBuilder::for(Metodologia::class)
            ->allowedFilters(['descricao'])
            ->allowedSorts(['id', 'descricao'])
            ->defaultSort('id')
            ->paginate(request()->input('per_page', 15))
            ->appends(request()->query());

        return MetodologiaResource::collection($metodologias)->response();
    }

    public function store(StoreMetodologiaRequest $request): JsonResponse
    {
        $metodologia = Metodologia::create($request->validated());

        return (new MetodologiaResource($metodologia))->response()->setStatusCode(201);
    }

    public function show(Metodologia $metodologia): JsonResponse
    {
        $metodologia->load('etapas');

        return (new MetodologiaResource($metodologia))->response();
    }

    public function update(UpdateMetodologiaRequest $request, Metodologia $metodologia): JsonResponse
    {
        $metodologia->update($request->validated());

        return (new MetodologiaResource($metodologia))->response();
    }

    public function destroy(Metodologia $metodologia): Response
    {
        $metodologia->delete();

        return response()->noContent();
    }
}
