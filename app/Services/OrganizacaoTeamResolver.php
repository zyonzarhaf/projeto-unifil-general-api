<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Contracts\PermissionsTeamResolver;

class OrganizacaoTeamResolver implements PermissionsTeamResolver
{
    /**
     * Team dos papéis fora de organização (super-administrador, backoffice).
     * model_has_roles.team_id não aceita null.
     */
    public const TEAM_SUPER_ADMINISTRADOR = 0;

    public function setPermissionsTeamId(int|string|Model|null $id): void
    {
        if ($id instanceof Model) {
            $id = $id->getKey();
        }

        app()->instance('spatie_team_id', $id);
    }

    public function getPermissionsTeamId(): int|string|null
    {
        // spatie_team_id tem precedência quando setado explicitamente
        // (ex: ao atribuir papéis em organizações diferentes do contexto atual)
        if (app()->bound('spatie_team_id')) {
            return app('spatie_team_id');
        }

        return app()->bound('current_organizacao_id') ? app('current_organizacao_id') : null;
    }
}
