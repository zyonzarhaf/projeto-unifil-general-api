<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Status;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Spatie\QueryBuilder\QueryBuilder;

class StatusController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $status = QueryBuilder::for(Status::class)
            ->allowedFilters(['nome'])
            ->allowedSorts(['id', 'nome'])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return response()->json($status);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $status = Status::create($validated);
        return response()->json($status, 201);
    }

    public function show(Status $status): JsonResponse
    {
        return response()->json($status);
    }

    public function update(Request $request, Status $status): JsonResponse
    {
        $validated = $request->validate([
            'nome' => 'required|string|max:255',
        ]);

        $status->update($validated);
        return response()->json($status);
    }

    public function destroy(Status $status): JsonResponse
    {
        $status->delete();
        return response()->json(null, 204);
    }
}
