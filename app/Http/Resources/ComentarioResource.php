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
            // Excluído continua na thread (mantém as respostas), sem o conteúdo
            'conteudo' => $this->trashed() ? null : $this->conteudo,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'deleted_at' => $this->deleted_at?->toISOString(),
            'tarefa_id' => $this->tarefa_id,
            'tarefa_titulo' => $this->whenLoaded('tarefa', fn () => $this->tarefa?->titulo),
            'usuario_id' => $this->user_id,
            'usuario_nome' => $this->whenLoaded('usuario', fn () => $this->usuario?->nome),
            'usuario_email' => $this->whenLoaded('usuario', fn () => $this->usuario?->email),
        ];
    }
}
