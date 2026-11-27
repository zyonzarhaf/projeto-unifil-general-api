<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MetodologiaIndexRequest;
use App\Http\Requests\MetodologiaStoreRequest;
use App\Http\Requests\MetodologiaUpdateRequest;
use App\Http\Resources\MetodologiaResource;
use App\Models\Metodologia;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class MetodologiaController extends Controller
{
    // Etapas na ordem da metodologia, para a resposta listar as descrições
    private function etapasOrdenadas(): array
    {
        return ['etapas' => fn ($query) => $query->orderBy('ordem')->orderBy('id')];
    }

    public function index(MetodologiaIndexRequest $request): JsonResponse
    {
        Gate::authorize('metodologias.listar');

        $items = QueryBuilder::for(Metodologia::query())
            ->with($this->etapasOrdenadas())
            ->withCount('etapas')
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('descricao'),
            ])
            ->allowedSorts(['id', 'descricao'])
            ->defaultSort('id')
            ->get();

        return MetodologiaResource::collection($items)->response();
    }

    public function store(MetodologiaStoreRequest $request): JsonResponse
    {
        Gate::authorize('metodologias.criar');

        $metodologia = (new Metodologia)->createMetodologia($request);
        $metodologia->load($this->etapasOrdenadas())->loadCount('etapas');

        return (new MetodologiaResource($metodologia))->response()->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        Gate::authorize('metodologias.visualizar');

        $metodologia = Metodologia::query()
            ->with($this->etapasOrdenadas())
            ->withCount('etapas')
            ->findOrFail($id);

        return (new MetodologiaResource($metodologia))->response();
    }

    public function update(MetodologiaUpdateRequest $request, int $id): JsonResponse
    {
        Gate::authorize('metodologias.atualizar');

        $metodologia = Metodologia::query()->findOrFail($id);
        $metodologia->updateMetodologia($request);
        $metodologia->load($this->etapasOrdenadas())->loadCount('etapas');

        return (new MetodologiaResource($metodologia))->response();
    }

    public function destroy(int $id): Response
    {
        Gate::authorize('metodologias.excluir');

        $metodologia = Metodologia::query()->findOrFail($id);
        $metodologia->delete();

        return response()->noContent();
    }
}
