<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjetoCtxResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titulo' => $this->titulo,
            'metodologia_id' => $this->whenLoaded('metodologia', fn () => $this->metodologia?->id),
            'metodologia_descricao' => $this->whenLoaded('metodologia', fn () => $this->metodologia?->descricao),
        ];
    }
}
