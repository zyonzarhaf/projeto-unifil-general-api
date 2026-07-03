<?php

namespace App\Models;

use App\Models\Scopes\OrganizacaoScope;
use Illuminate\Database\Eloquent\Model;

abstract class OrganizacaoModel extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope(new OrganizacaoScope);

        static::creating(function (Model $model) {
            if (app()->bound('current_organizacao_id') && ! $model->organizacao_id) {
                $model->organizacao_id = app('current_organizacao_id');
            }
        });
    }
}
