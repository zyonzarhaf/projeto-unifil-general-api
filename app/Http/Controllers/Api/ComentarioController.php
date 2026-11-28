<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ComentarioIndexRequest;
use App\Http\Requests\ComentarioStoreRequest;
use App\Http\Requests\ComentarioUpdateRequest;
use App\Http\Resources\ComentarioResource;
use App\Models\Comentario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class ComentarioController extends Controller
{
    public function index(ComentarioIndexRequest $request): JsonResponse
    {
        Gate::authorize('comentarios.listar');

        $comentarios = QueryBuilder::for(Comentario::query()->withTrashed()->forSelectedProjeto())
            ->with(['tarefa', 'usuario'])
            ->allowedFilters([AllowedFilter::exact('id'), AllowedFilter::exact('tarefa_id')])
            ->allowedSorts(['id', 'created_at'])
            ->defaultSort('-created_at')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return ComentarioResource::collection($comentarios)->response();
    }

    public function store(ComentarioStoreRequest $request): JsonResponse
    {
        Gate::authorize('comentarios.criar');

        $comentario = (new Comentario)->createComentario($request);
        $comentario->load(['tarefa', 'usuario']);

        return (new ComentarioResource($comentario))->response()->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        Gate::authorize('comentarios.visualizar');

        $comentario = Comentario::query()->forSelectedProjeto()->with(['tarefa', 'usuario'])->findOrFail($id);

        return (new ComentarioResource($comentario))->response();
    }

    public function update(ComentarioUpdateRequest $request, int $id): JsonResponse
    {
        Gate::authorize('comentarios.atualizar');

        $comentario = Comentario::query()->forSelectedProjeto()->findOrFail($id);
        abort_if($comentario->user_id !== $request->user()->id, 403, 'Só o autor altera o comentário');
        $comentario->updateComentario($request);
        $comentario->load(['tarefa', 'usuario']);

        return (new ComentarioResource($comentario))->response();
    }

    public function destroy(Request $request, int $id): Response
    {
        Gate::authorize('comentarios.excluir');

        $comentario = Comentario::query()->forSelectedProjeto()->findOrFail($id);
        abort_if($comentario->user_id !== $request->user()->id, 403, 'Só o autor exclui o comentário');
        $comentario->delete();

        return response()->noContent();
    }
}
