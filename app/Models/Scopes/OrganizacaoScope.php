<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class OrganizacaoScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (! app()->bound('current_organizacao_id')) {
            $builder->whereRaw('1 = 0');

            return;
        }

        $builder->where($model->getTable().'.organizacao_id', app('current_organizacao_id'));
    }
}
