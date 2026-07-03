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
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'data_inicio' => $this->data_inicio?->toDateString(),
            'data_fim' => $this->data_fim?->toDateString(),
            'data_vencimento' => $this->data_vencimento?->toDateString(),
            'metodologia' => $this->whenLoaded('metodologia', fn () => [
                'id' => $this->metodologia->id,
                'descricao' => $this->metodologia->descricao,
            ]),
            'status' => $this->whenLoaded('status', fn () => [
                'id' => $this->status->id,
                'descricao' => $this->status->descricao,
            ]),
            'tarefas_count' => $this->when(isset($this->tarefas_count), $this->tarefas_count),
        ];
    }
}
