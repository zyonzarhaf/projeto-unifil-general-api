<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TarefaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'projeto_id' => $this->projeto_id,
            'status_id' => $this->status_id,
            'user_id' => $this->user_id,
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'data_inicio' => $this->data_inicio,
            'data_fim' => $this->data_fim,
            'data_vencimento' => $this->data_vencimento,
            'etapa_id' => $this->etapa_id,
            'projeto' => new ProjetoResource($this->whenLoaded('projeto')),
            'status' => new StatusResource($this->whenLoaded('status')),
            'etapa' => new EtapaResource($this->whenLoaded('etapa')),
            'user' => new UsuarioResource($this->whenLoaded('user')),
            'comentarios' => ComentarioResource::collection($this->whenLoaded('comentarios')),
        ];
    }
}
