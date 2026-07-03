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
            'ordem' => $this->ordem,
            'duracao' => $this->duracao,
            'metodologia_id' => $this->metodologia_id,
            'metodologia_descricao' => $this->whenLoaded('metodologia', fn () => $this->metodologia?->descricao),
        ];
    }
}
