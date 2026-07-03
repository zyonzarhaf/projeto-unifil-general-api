<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CanvasResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'metodologia_id' => $this->id,
            'canvas_state' => $this->canvas_state,
        ];
    }
}
