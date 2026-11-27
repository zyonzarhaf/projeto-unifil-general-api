<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\OrganizacaoIndexRequest;
use App\Http\Requests\OrganizacaoStoreRequest;
use App\Http\Requests\OrganizacaoUpdateRequest;
use App\Http\Resources\OrganizacaoResource;
use App\Models\Organizacao;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class OrganizacaoController extends Controller
{
    public function index(OrganizacaoIndexRequest $request): JsonResponse
    {
        Gate::authorize('organizacoes.listar');

        $organizacoes = QueryBuilder::for(Organizacao::query())
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('nome'),
                AllowedFilter::partial('slug'),
                AllowedFilter::partial('email'),
                AllowedFilter::partial('cpf_cnpj'),
            ])
            ->allowedSorts(['id', 'nome', 'slug', 'email'])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return OrganizacaoResource::collection($organizacoes)->response();
    }

    public function store(OrganizacaoStoreRequest $request): JsonResponse
    {
        Gate::authorize('organizacoes.criar');

        $organizacao = (new Organizacao)->createOrganizacao($request);

        return (new OrganizacaoResource($organizacao))->response()->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        Gate::authorize('organizacoes.visualizar');

        $organizacao = Organizacao::query()->findOrFail($id);

        return (new OrganizacaoResource($organizacao))->response();
    }

    public function update(OrganizacaoUpdateRequest $request, int $id): JsonResponse
    {
        Gate::authorize('organizacoes.atualizar');

        $organizacao = Organizacao::query()->findOrFail($id);
        $organizacao->updateOrganizacao($request);

        return (new OrganizacaoResource($organizacao))->response();
    }

    public function destroy(int $id): Response|JsonResponse
    {
        Gate::authorize('organizacoes.excluir');

        $organizacao = Organizacao::query()->findOrFail($id);

        // As chaves estrangeiras barrariam a exclusão com erro de banco: responde 409 antes
        if ($organizacao->temVinculos()) {
            return response()->json(['error' => 'Organização possui usuários ou dados vinculados'], 409);
        }

        $organizacao->deleteOrganizacao();

        return response()->noContent();
    }
}
