<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CanvasUpdateRequest;
use App\Http\Resources\CanvasResource;
use App\Models\Metodologia;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class CanvasController extends Controller
{
    public function show(int $metodologia): JsonResponse
    {
        Gate::authorize('metodologias.visualizar');

        $model = Metodologia::query()->findOrFail($metodologia);

        return (new CanvasResource($model))->response();
    }

    public function update(CanvasUpdateRequest $request, int $metodologia): JsonResponse
    {
        Gate::authorize('metodologias.atualizar');

        $model = Metodologia::query()->findOrFail($metodologia);

        $model->updateCanvas($request);

        return (new CanvasResource($model))->response();
    }
}
