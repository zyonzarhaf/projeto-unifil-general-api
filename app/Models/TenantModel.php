<?php

namespace App\Models;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Model;

abstract class TenantModel extends Model
{
    protected static function booted(): void
    {
        static::addGlobalScope(new TenantScope);

        static::creating(function (Model $model) {
            if (app()->bound('current_tenant_id') && ! $model->tenant_id) {
                $model->tenant_id = app('current_tenant_id');
            }
        });
    }

    public function getConnectionName()
    {
        $tenant = app()->bound('current_tenant') ? app('current_tenant') : null;

        if ($tenant && $tenant->hasDedicatedDatabase()) {
            return 'tenant';
        }

        return parent::getConnectionName();
    }
}
