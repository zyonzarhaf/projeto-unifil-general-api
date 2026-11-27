<?php

use App\Models\Usuario;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Gate;

// Quem está com o canvas do projeto aberto (só o projeto da sessão)
Broadcast::channel('projeto.{projetoId}.canvas', function (Usuario $usuario, int $projetoId) {
    if ($projetoId !== app('current_projeto_id') || ! Gate::forUser($usuario)->allows('projetos.visualizar')) {
        return false;
    }

    return [
        'id' => $usuario->id,
        'nome' => $usuario->nome,
        'sobrenome' => $usuario->sobrenome,
        'usuario' => $usuario->usuario,
    ];
}, ['guards' => ['api']]);
