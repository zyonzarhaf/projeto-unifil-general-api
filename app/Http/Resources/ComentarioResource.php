<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ComentarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tarefa_id' => $this->tarefa_id,
            'usuario_id' => $this->usuario_id,
            'parent_id' => $this->parent_id,
            'conteudo' => $this->conteudo,
            'created_at' => $this->created_at?->toISOString(),
            'usuario' => $this->whenLoaded('usuario', fn () => [
                'id' => $this->usuario->id,
                'nome' => $this->usuario->nome,
            ]),
        ];
    }
}
