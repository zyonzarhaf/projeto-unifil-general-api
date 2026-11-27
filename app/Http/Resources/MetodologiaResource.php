<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MetodologiaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'descricao' => $this->descricao,
            'etapas_count' => $this->when(isset($this->etapas_count), $this->etapas_count),
            'etapas_descricoes' => $this->whenLoaded('etapas', fn () => $this->etapas->pluck('descricao')),
        ];
    }
}
