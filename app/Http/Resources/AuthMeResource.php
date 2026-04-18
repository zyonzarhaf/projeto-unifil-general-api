<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthMeResource extends JsonResource
{
    protected $selectedTenant;

    public function __construct($resource, $selectedTenant = null)
    {
        parent::__construct($resource);
        $this->selectedTenant = $selectedTenant;
    }

    public function toArray(Request $request): array
    {
        return [
            'usuario' => [
                'id' => $this->id,
                'nome' => $this->nome,
                'sobrenome' => $this->sobrenome,
                'usuario' => $this->usuario,
                'email' => $this->email,
            ],
            'tenant' => $this->selectedTenant
                ? new TenantResource($this->selectedTenant)
                : null,
        ];
    }
}
