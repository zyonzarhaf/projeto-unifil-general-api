<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TenantResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'slug' => $this->whenHas('slug'),
            'database' => $this->whenHas('database'),
            'db_driver' => $this->whenHas('db_driver'),
            'db_host' => $this->whenHas('db_host'),
            'db_port' => $this->whenHas('db_port'),
            'db_username' => $this->whenHas('db_username'),
            'email' => $this->whenHas('email'),
            'cpf_cnpj' => $this->whenHas('cpf_cnpj'),
            'created_at' => $this->whenHas('created_at'),
            'updated_at' => $this->whenHas('updated_at'),
        ];
    }
}
