<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class OrganizacaoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'slug' => $this->slug,
            'email' => $this->email,
            'cpf_cnpj' => $this->cpf_cnpj,
            'papel' => $this->when(isset($this->papel), $this->papel),
        ];
    }
}
