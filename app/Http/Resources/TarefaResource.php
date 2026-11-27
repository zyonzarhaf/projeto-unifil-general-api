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
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'data_inicio' => $this->data_inicio?->toDateString(),
            'data_fim' => $this->data_fim?->toDateString(),
            'prioridade' => $this->prioridade,
            'horas_gastas' => $this->horas_gastas,
            'projeto_id' => $this->projeto_id,
            'projeto_titulo' => $this->whenLoaded('projeto', fn () => $this->projeto?->titulo),
            'etapa_id' => $this->etapa_id,
            'etapa_descricao' => $this->whenLoaded('etapa', fn () => $this->etapa?->descricao),
            'status_id' => $this->status_id,
            'status_descricao' => $this->whenLoaded('status', fn () => $this->status?->descricao),
            'usuario_id' => $this->usuario_id,
            'usuario_nome' => $this->whenLoaded('usuario', fn () => $this->usuario?->nome),
        ];
    }
}
