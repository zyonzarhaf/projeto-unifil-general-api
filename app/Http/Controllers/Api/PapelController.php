<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PapelStoreRequest;
use App\Http\Requests\PapelUpdateRequest;
use App\Http\Resources\PapelResource;
use App\Models\Papel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\QueryBuilder;

class PapelController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        Gate::authorize('papeis.list');

        $items = QueryBuilder::for(Papel::query()->forSelectedProjeto())
            ->allowedSorts(['id', 'descricao'])
            ->defaultSort('id')
            ->get();

        return PapelResource::collection($items)->response();
    }

    public function store(PapelStoreRequest $request): JsonResponse
    {
        Gate::authorize('papeis.create');

        $papel = Papel::create($request->validated());

        return (new PapelResource($papel))->response()->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        Gate::authorize('papeis.show');

        $papel = Papel::query()->forSelectedProjeto()->findOrFail($id);

        return (new PapelResource($papel))->response();
    }

    public function update(PapelUpdateRequest $request, int $id): JsonResponse
    {
        Gate::authorize('papeis.update');

        $papel = Papel::query()->forSelectedProjeto()->findOrFail($id);
        $papel->update($request->validated());

        return (new PapelResource($papel))->response();
    }

    public function destroy(int $id): Response
    {
        Gate::authorize('papeis.delete');

        $papel = Papel::query()->forSelectedProjeto()->findOrFail($id);
        $papel->delete();

        return response()->noContent();
    }
}
