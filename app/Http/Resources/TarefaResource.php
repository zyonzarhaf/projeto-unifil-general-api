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
            'projeto' => $this->whenLoaded('projeto', fn () => [
                'id' => $this->projeto->id,
                'titulo' => $this->projeto->titulo,
            ]),
            'etapa' => $this->whenLoaded('etapa', fn () => [
                'id' => $this->etapa->id,
                'descricao' => $this->etapa->descricao,
            ]),
            'status' => $this->whenLoaded('status', fn () => [
                'id' => $this->status->id,
                'descricao' => $this->status->descricao,
            ]),
        ];
    }
}
