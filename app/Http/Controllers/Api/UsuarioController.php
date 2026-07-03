<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UsuarioIndexRequest;
use App\Http\Requests\UsuarioStoreRequest;
use App\Http\Requests\UsuarioUpdateRequest;
use App\Http\Resources\UsuarioResource;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class UsuarioController extends Controller
{
    public function index(UsuarioIndexRequest $request): JsonResponse
    {
        Gate::authorize('usuarios.list');

        $query = Usuario::paraUsuarioAutenticado('usuarios.list-cross-organizacao');

        $usuarios = QueryBuilder::for($query)
            ->with(['roles'])
            ->allowedFilters([
                AllowedFilter::exact('id'),
                AllowedFilter::partial('nome'),
                AllowedFilter::partial('sobrenome'),
                AllowedFilter::partial('email'),
            ])
            ->allowedSorts(['id', 'nome', 'sobrenome', 'email'])
            ->defaultSort('id')
            ->paginate($request->input('per_page', 15))
            ->appends(request()->query());

        return UsuarioResource::collection($usuarios)->response();
    }

    public function store(UsuarioStoreRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $organizacaoIds = $validated['organizacao_ids'] ?? [app('current_organizacao_id')];
        $role = $validated['role'] ?? 'membro';

        unset($validated['organizacao_ids'], $validated['role']);

        $usuario = Usuario::create($validated);
        $usuario->organizacoes()->attach($organizacaoIds);

        foreach ($organizacaoIds as $organizacaoId) {
            setPermissionsTeamId($organizacaoId);
            $usuario->assignRole($role);
        }

        $usuario->load(['roles']);

        return (new UsuarioResource($usuario))->response()->setStatusCode(201);
    }

    public function show(int $id): JsonResponse
    {
        Gate::authorize('usuarios.show');

        $usuario = Usuario::paraUsuarioAutenticado('usuarios.show-cross-organizacao')
            ->with(['roles'])
            ->findOrFail($id);

        return (new UsuarioResource($usuario))->response();
    }

    public function update(UsuarioUpdateRequest $request, int $id): JsonResponse
    {
        $usuario = Usuario::paraUsuarioAutenticado('usuarios.update-cross-organizacao')
            ->findOrFail($id);

        $validated = $request->validated();
        $organizacaoIds = $validated['organizacao_ids'] ?? null;
        $role = $validated['role'] ?? null;
        unset($validated['organizacao_ids'], $validated['role']);

        $usuario->update($validated);

        if ($organizacaoIds !== null) {
            $currentIds = $usuario->organizacoes()->pluck('organizacao_id')->toArray();
            $newIds = array_diff($organizacaoIds, $currentIds);
            $removedIds = array_diff($currentIds, $organizacaoIds);

            $usuario->organizacoes()->sync($organizacaoIds);

            foreach ($newIds as $orgId) {
                setPermissionsTeamId($orgId);
                $usuario->assignRole($role ?? 'membro');
            }

            foreach ($removedIds as $orgId) {
                setPermissionsTeamId($orgId);
                $usuario->roles()->detach();
            }
        }

        if ($role !== null && $organizacaoIds === null) {
            foreach ($usuario->organizacoes as $org) {
                setPermissionsTeamId($org->id);
                $usuario->syncRoles([$role]);
            }
        }

        $usuario->load(['roles']);

        return (new UsuarioResource($usuario))->response();
    }

    public function destroy(int $id): Response
    {
        Gate::authorize('usuarios.delete');

        $usuario = Usuario::paraUsuarioAutenticado('usuarios.delete-cross-organizacao')
            ->findOrFail($id);
        $usuario->delete();

        return response()->noContent();
    }
}
