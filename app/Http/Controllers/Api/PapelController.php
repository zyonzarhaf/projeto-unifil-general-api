<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePapelRequest;
use App\Http\Requests\UpdatePapelRequest;
use App\Http\Resources\PapelResource;
use App\Models\Papel;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Spatie\QueryBuilder\QueryBuilder;

class PapelController extends Controller
{
    public function index(): JsonResponse
    {
        $papeis = QueryBuilder::for(Papel::class)
            ->allowedFilters(['descricao'])
            ->allowedSorts(['id', 'descricao'])
            ->defaultSort('id')
            ->paginate(request()->input('per_page', 15))
            ->appends(request()->query());

        return PapelResource::collection($papeis)->response();
    }

    public function store(StorePapelRequest $request): JsonResponse
    {
        $papel = Papel::create($request->validated());

        return (new PapelResource($papel))->response()->setStatusCode(201);
    }

    public function show(Papel $papel): JsonResponse
    {
        return (new PapelResource($papel))->response();
    }

    public function update(UpdatePapelRequest $request, Papel $papel): JsonResponse
    {
        $papel->update($request->validated());

        return (new PapelResource($papel))->response();
    }

    public function destroy(Papel $papel): Response
    {
        $papel->delete();

        return response()->noContent();
    }
}
