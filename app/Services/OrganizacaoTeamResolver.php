<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Contracts\PermissionsTeamResolver;

class OrganizacaoTeamResolver implements PermissionsTeamResolver
{
    public function setPermissionsTeamId(int|string|Model|null $id): void
    {
        if ($id instanceof Model) {
            $id = $id->getKey();
        }

        app()->instance('spatie_team_id', $id);
    }

    public function getPermissionsTeamId(): int|string|null
    {
        if (app()->bound('current_organizacao_id')) {
            return app('current_organizacao_id');
        }

        return app()->bound('spatie_team_id') ? app('spatie_team_id') : null;
    }
}
