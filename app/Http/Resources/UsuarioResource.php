<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Gate;

class UsuarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'sobrenome' => $this->sobrenome,
            'usuario' => $this->usuario,
            'email' => $this->email,
            'role' => $this->when(
                Gate::allows('usuarios.view-role'),
                fn () => $this->roles->first()?->name
            ),
            'organizacoes' => $this->when(
                Gate::allows('usuarios.view-organizacoes'),
                fn () => $this->organizacoes->map(fn ($o) => [
                    'id' => $o->id,
                    'nome' => $o->nome,
                ])
            ),
        ];
    }
}
