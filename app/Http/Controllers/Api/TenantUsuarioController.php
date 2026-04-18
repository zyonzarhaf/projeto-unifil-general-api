<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTenantUsuarioRequest;
use App\Http\Requests\UpdateTenantUsuarioRequest;
use App\Http\Resources\UsuarioResource;
use App\Models\Usuario;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Hash;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class TenantUsuarioController extends Controller
{
    public function index(): JsonResponse
    {
        $tenant = app('current_tenant');
        $userIds = $tenant->users()->pluck('usuarios.id');

        $usuarios = QueryBuilder::for(Usuario::class)
            ->whereIn('id', $userIds)
            ->allowedFilters([
                AllowedFilter::partial('nome'),
                AllowedFilter::partial('email'),
                AllowedFilter::partial('usuario'),
            ])
            ->allowedSorts(['id', 'nome', 'sobrenome', 'email', 'usuario'])
            ->defaultSort('nome')
            ->paginate(request()->input('per_page', 15))
            ->appends(request()->query());

        return UsuarioResource::collection($usuarios)->response();
    }

    public function show(int $usuario): JsonResponse
    {
        $tenant = app('current_tenant');
        $user = $tenant->users()->where('usuarios.id', $usuario)->firstOrFail();

        return (new UsuarioResource($user))->response();
    }

    public function store(StoreTenantUsuarioRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        $usuario = Usuario::create($data);

        $tenant = app('current_tenant');
        $tenant->users()->attach($usuario->id, ['role' => 'member']);

        return (new UsuarioResource($usuario))->response()->setStatusCode(201);
    }

    public function update(UpdateTenantUsuarioRequest $request, int $usuario): JsonResponse
    {
        $tenant = app('current_tenant');
        $user = $tenant->users()->where('usuarios.id', $usuario)->firstOrFail();

        $data = $request->validated();
        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        }

        $user->update($data);

        return (new UsuarioResource($user))->response();
    }

    public function destroy(int $usuario): Response
    {
        $tenant = app('current_tenant');
        $tenant->users()->detach($usuario);

        return response()->noContent();
    }
}
