<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CanvasUpdateRequest;
use App\Models\Metodologia;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class CanvasController extends Controller
{
    public function show(int $metodologia): JsonResponse
    {
        Gate::authorize('metodologias.show');

        $model = Metodologia::query()->findOrFail($metodologia);

        return response()->json([
            'data' => [
                'metodologia_id' => $model->id,
                'canvas_state' => $model->canvas_state,
            ],
        ]);
    }

    public function update(CanvasUpdateRequest $request, int $metodologia): JsonResponse
    {
        Gate::authorize('metodologias.update');

        $model = Metodologia::query()->findOrFail($metodologia);

        $model->update(['canvas_state' => $request->validated()['canvas_state']]);

        return response()->json([
            'data' => [
                'metodologia_id' => $model->id,
                'canvas_state' => $model->canvas_state,
            ],
        ]);
    }
}
