<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PapelIndexRequest;
use App\Http\Requests\PapelStoreRequest;
use App\Http\Requests\PapelUpdateRequest;
use App\Http\Resources\PapelResource;
use App\Models\Papel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class PapelController extends Controller
{
    public function index(PapelIndexRequest $request): JsonResponse
    {
        Gate::authorize('papeis.listar');

        $items = QueryBuilder::for(Papel::query()->forSelectedProjeto())
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('descricao'),
            ])
            ->allowedSorts(['id', 'descricao'])
            ->defaultSort('id')
            ->get();

        return PapelResource::collection($items)->response();
    }

    public function store(PapelStoreRequest $request): JsonResponse
    {
        Gate::authorize('papeis.criar');

        $papel = (new Papel)->createPapel($request);

        return (new PapelResource($papel))->response()->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        Gate::authorize('papeis.visualizar');

        $papel = Papel::query()->forSelectedProjeto()->findOrFail($id);

        return (new PapelResource($papel))->response();
    }

    public function update(PapelUpdateRequest $request, int $id): JsonResponse
    {
        Gate::authorize('papeis.atualizar');

        $papel = Papel::query()->forSelectedProjeto()->findOrFail($id);
        $papel->updatePapel($request);

        return (new PapelResource($papel))->response();
    }

    public function destroy(int $id): Response
    {
        Gate::authorize('papeis.excluir');

        $papel = Papel::query()->forSelectedProjeto()->findOrFail($id);
        $papel->delete();

        return response()->noContent();
    }
}
