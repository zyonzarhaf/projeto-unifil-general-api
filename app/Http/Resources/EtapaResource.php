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
            'metodologia_id' => $this->metodologia_id,
            'descricao' => $this->descricao,
            'ordem' => $this->ordem,
            'duracao' => $this->duracao,
            'metodologia' => $this->whenLoaded('metodologia', fn () => [
                'id' => $this->metodologia->id,
                'descricao' => $this->metodologia->descricao,
            ]),
        ];
    }
}
