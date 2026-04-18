<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UsuarioResource;
use App\Models\Projeto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProjetoUsuarioController extends Controller
{
    public function index(Projeto $projeto): JsonResponse
    {
        return UsuarioResource::collection($projeto->usuarios)->response();
    }

    public function store(Request $request, Projeto $projeto): JsonResponse
    {
        $request->validate(['usuario_id' => 'required|exists:usuarios,id']);
        $projeto->usuarios()->syncWithoutDetaching([$request->usuario_id]);

        return UsuarioResource::collection($projeto->usuarios()->get())->response()->setStatusCode(201);
    }

    public function destroy(Projeto $projeto, int $usuarioId): Response
    {
        $projeto->usuarios()->detach($usuarioId);

        return response()->noContent();
    }
}
