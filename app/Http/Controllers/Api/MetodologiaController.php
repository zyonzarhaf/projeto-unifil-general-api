<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MetodologiaIndexRequest;
use App\Http\Requests\MetodologiaStoreRequest;
use App\Http\Requests\MetodologiaUpdateRequest;
use App\Http\Resources\MetodologiaResource;
use App\Models\Metodologia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\QueryBuilder;

class MetodologiaController extends Controller
{
    public function index(MetodologiaIndexRequest $request): JsonResponse
    {
        Gate::authorize('metodologias.list');

        $items = QueryBuilder::for(Metodologia::query())
            ->allowedSorts(['id', 'descricao'])
            ->defaultSort('id')
            ->get();

        return MetodologiaResource::collection($items)->response();
    }

    public function store(MetodologiaStoreRequest $request): JsonResponse
    {
        Gate::authorize('metodologias.create');

        $metodologia = (new Metodologia)->createMetodologia($request);

        return (new MetodologiaResource($metodologia))->response()->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        Gate::authorize('metodologias.show');

        $metodologia = Metodologia::query()->findOrFail($id);

        return (new MetodologiaResource($metodologia))->response();
    }

    public function update(MetodologiaUpdateRequest $request, int $id): JsonResponse
    {
        Gate::authorize('metodologias.update');

        $metodologia = Metodologia::query()->findOrFail($id);
        $metodologia->updateMetodologia($request);

        return (new MetodologiaResource($metodologia))->response();
    }

    public function destroy(int $id): Response
    {
        Gate::authorize('metodologias.delete');

        $metodologia = Metodologia::query()->findOrFail($id);
        $metodologia->delete();

        return response()->noContent();
    }
}
