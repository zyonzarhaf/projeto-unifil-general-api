<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StatusIndexRequest;
use App\Http\Requests\StatusStoreRequest;
use App\Http\Requests\StatusUpdateRequest;
use App\Http\Resources\StatusResource;
use App\Models\Status;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class StatusController extends Controller
{
    public function index(StatusIndexRequest $request): JsonResponse
    {
        Gate::authorize('status.listar');

        $items = QueryBuilder::for(Status::query()->forSelectedProjeto())
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('descricao'),
            ])
            ->allowedSorts(['id', 'descricao'])
            ->defaultSort('id')
            ->get();

        return StatusResource::collection($items)->response();
    }

    public function store(StatusStoreRequest $request): JsonResponse
    {
        Gate::authorize('status.criar');

        $status = (new Status)->createStatus($request);

        return (new StatusResource($status))->response()->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        Gate::authorize('status.visualizar');

        $status = Status::query()->forSelectedProjeto()->findOrFail($id);

        return (new StatusResource($status))->response();
    }

    public function update(StatusUpdateRequest $request, int $id): JsonResponse
    {
        Gate::authorize('status.atualizar');

        $status = Status::query()->forSelectedProjeto()->findOrFail($id);
        $status->updateStatus($request);

        return (new StatusResource($status))->response();
    }

    public function destroy(int $id): Response
    {
        Gate::authorize('status.excluir');

        $status = Status::query()->forSelectedProjeto()->findOrFail($id);
        $status->delete();

        return response()->noContent();
    }
}
