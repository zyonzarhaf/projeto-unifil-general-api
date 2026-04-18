<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjetoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'metodologia_id' => $this->metodologia_id,
            'status_id' => $this->status_id,
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'data_inicio' => $this->data_inicio,
            'data_fim' => $this->data_fim,
            'data_vencimento' => $this->data_vencimento,
            'metodologia' => new MetodologiaResource($this->whenLoaded('metodologia')),
            'status' => new StatusResource($this->whenLoaded('status')),
            'tarefas' => TarefaResource::collection($this->whenLoaded('tarefas')),
            'usuarios' => UsuarioResource::collection($this->whenLoaded('usuarios')),
            'tarefas_count' => $this->when(isset($this->tarefas_count), $this->tarefas_count),
        ];
    }
}
