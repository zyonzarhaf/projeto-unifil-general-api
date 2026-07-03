<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PerfilUpdateRequest;
use App\Http\Resources\UsuarioResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $usuario = $request->user();
        $usuario->load(['roles']);

        return (new UsuarioResource($usuario))->response();
    }

    public function update(PerfilUpdateRequest $request): JsonResponse
    {
        $usuario = $request->user();
        $usuario->update($request->validated());
        $usuario->load(['roles']);

        return (new UsuarioResource($usuario))->response();
    }
}
