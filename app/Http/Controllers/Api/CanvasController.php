<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CanvasUpdateRequest;
use App\Http\Resources\CanvasResource;
use App\Models\Projeto;
use App\Services\Canvas\CanvasService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

/**
 * Canvas do projeto da sessão. As operações de CRUD exigem, além de
 * projetos.atualizar, as permissões de cada entidade
 */
class CanvasController extends Controller
{
    public function __construct(protected CanvasService $canvasService) {}

    public function show(): JsonResponse
    {
        Gate::authorize('projetos.visualizar');

        $projeto = Projeto::query()->findOrFail(app('current_projeto_id'));

        return (new CanvasResource($projeto))->response();
    }

    public function update(CanvasUpdateRequest $request): JsonResponse
    {
        Gate::authorize('projetos.atualizar');

        $projeto = Projeto::query()->findOrFail(app('current_projeto_id'));

        $refs = $this->canvasService->salvar($projeto, $request);

        // refs: id de cada entidade criada, pela ref que o front mandou
        return (new CanvasResource($projeto))->additional(['refs' => (object) $refs])->response();
    }
}
