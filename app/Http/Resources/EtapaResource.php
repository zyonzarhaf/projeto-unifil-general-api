<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EtapaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'descricao' => $this->descricao,
            'metodologia_id' => $this->metodologia_id,
            'duracao' => $this->duracao,
            'ordem' => $this->ordem,
            'data_inicio' => $this->data_inicio,
            'data_fim' => $this->data_fim,
            'metodologia' => new MetodologiaResource($this->whenLoaded('metodologia')),
        ];
    }
}
