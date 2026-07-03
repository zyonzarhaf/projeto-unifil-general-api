<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthMeResource extends JsonResource
{
    public function __construct(
        $resource,
        protected $organizacao = null,
        protected $projeto = null,
    ) {
        parent::__construct($resource);
    }

    public function toArray(Request $request): array
    {
        $isSuperAdmin = $this->resource->hasRole('super-admin');

        return [
            'usuario_id' => $this->id,
            'usuario_nome' => $this->nome,
            'usuario_sobrenome' => $this->sobrenome,
            'usuario_usuario' => $this->usuario,
            'usuario_email' => $this->email,
            'organizacao_id' => $this->organizacao?->id,
            'organizacao_nome' => $this->organizacao?->nome,
            'projeto_id' => $this->projeto?->id,
            'projeto_titulo' => $this->projeto?->titulo,
            'usuario_papel' => $isSuperAdmin
                ? 'super-admin'
                : ($this->organizacao
                    ? ($this->resource->getRoleNames()->first() ?? 'membro')
                    : null),
            'usuario_permissoes' => $isSuperAdmin
                ? $this->resource->getAllPermissions()->pluck('name')->toArray()
                : $this->resource->getPermissionsViaRoles()->pluck('name')->toArray(),
        ];
    }
}
