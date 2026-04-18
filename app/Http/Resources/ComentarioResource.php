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
            'user_id' => $this->user_id,
            'parent_id' => $this->parent_id,
            'conteudo' => $this->conteudo,
            'deleted_at' => $this->deleted_at,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => new UsuarioResource($this->whenLoaded('user')),
            'replies' => ComentarioResource::collection($this->whenLoaded('replies')),
        ];
    }
}
