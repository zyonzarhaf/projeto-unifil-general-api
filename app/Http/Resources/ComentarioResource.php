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
            'parent_id' => $this->parent_id,
            'conteudo' => $this->conteudo,
            'created_at' => $this->created_at?->toISOString(),
            'tarefa' => $this->whenLoaded('tarefa', fn () => [
                'id' => $this->tarefa->id,
                'titulo' => $this->tarefa->titulo,
            ]),
            'usuario' => $this->whenLoaded('usuario', fn () => [
                'id' => $this->usuario->id,
                'nome' => $this->usuario->nome,
            ]),
        ];
    }
}
