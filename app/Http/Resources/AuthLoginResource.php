<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthLoginResource extends JsonResource
{
    protected ?string $token;

    public function __construct($resource, ?string $token = null)
    {
        parent::__construct($resource);
        $this->token = $token;
    }

    public function toArray(Request $request): array
    {
        return [
            'user' => [
                'id' => $this->id,
                'nome' => $this->nome,
                'sobrenome' => $this->sobrenome,
                'usuario' => $this->usuario,
                'email' => $this->email,
            ],
            'token' => $this->token,
        ];
    }
}
