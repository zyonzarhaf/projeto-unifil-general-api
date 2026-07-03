<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Metodologia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

    public function update(Request $request, int $metodologia): JsonResponse
    {
        Gate::authorize('metodologias.update');

        $model = Metodologia::query()->findOrFail($metodologia);

        $validated = $request->validate([
            'canvas_state' => ['required', 'array'],
            'canvas_state.nodes' => ['present', 'array'],
            'canvas_state.edges' => ['present', 'array'],
            'canvas_state.viewport' => ['nullable', 'array'],
        ]);

        $model->update(['canvas_state' => $validated['canvas_state']]);

        return response()->json([
            'data' => [
                'metodologia_id' => $model->id,
                'canvas_state' => $model->canvas_state,
            ],
        ]);
    }
}
