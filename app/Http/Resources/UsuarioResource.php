<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class UsuarioResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nome' => $this->nome,
            'sobrenome' => $this->sobrenome,
            'usuario' => $this->usuario,
            'email' => $this->email,
            // Com usuarios.visualizar-organizacoes: todas; sem: só a do contexto
            'organizacoes_papeis' => $this->getOrganizacoesPapeis(),
        ];
    }

    private function getOrganizacoesPapeis(): array
    {
        $papeisPorOrganizacao = DB::table('model_has_roles')
            ->join('roles', 'roles.id', '=', 'model_has_roles.role_id')
            ->where('model_has_roles.model_id', $this->id)
            ->where('model_has_roles.model_type', get_class($this->resource))
            ->whereNotNull('model_has_roles.team_id')
            ->pluck('roles.name', 'model_has_roles.team_id')
            ->toArray();

        $organizacoes = Gate::allows('usuarios.visualizar-organizacoes')
            ? $this->organizacoes
            : $this->organizacoes->where(
                'id',
                app()->bound('current_organizacao_id') ? app('current_organizacao_id') : null
            );

        return $organizacoes->map(fn ($organizacao) => [
            'organizacao_id' => $organizacao->id,
            'organizacao_nome' => $organizacao->nome,
            'papel' => $papeisPorOrganizacao[$organizacao->id] ?? null,
        ])->values()->toArray();
    }
}
