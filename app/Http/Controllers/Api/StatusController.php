<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStatusRequest;
use App\Http\Requests\UpdateStatusRequest;
use App\Http\Resources\StatusResource;
use App\Models\Status;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Spatie\QueryBuilder\QueryBuilder;

class StatusController extends Controller
{
    public function index(): JsonResponse
    {
        $status = QueryBuilder::for(Status::class)
            ->allowedFilters(['descricao'])
            ->allowedSorts(['id', 'descricao'])
            ->defaultSort('id')
            ->paginate(request()->input('per_page', 15))
            ->appends(request()->query());

        return StatusResource::collection($status)->response();
    }

    public function store(StoreStatusRequest $request): JsonResponse
    {
        $status = Status::create($request->validated());

        return (new StatusResource($status))->response()->setStatusCode(201);
    }

    public function show(Status $status): JsonResponse
    {
        return (new StatusResource($status))->response();
    }

    public function update(UpdateStatusRequest $request, Status $status): JsonResponse
    {
        $status->update($request->validated());

        return (new StatusResource($status))->response();
    }

    public function destroy(Status $status): Response
    {
        $status->delete();

        return response()->noContent();
    }
}
