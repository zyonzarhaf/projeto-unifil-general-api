<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

trait FiltersByProjeto
{
    protected static function bootFiltersByProjeto(): void
    {
        static::creating(function (Model $model) {
            if (app()->bound('current_projeto_id') && ! $model->projeto_id) {
                $model->projeto_id = app('current_projeto_id');
            }
        });
    }

    public function scopeForSelectedProjeto(Builder $builder): void
    {
        $projetoId = static::getSelectedProjetoId();

        if ($projetoId) {
            $builder->where(function (Builder $query) use ($projetoId) {
                $query->where($this->getTable().'.projeto_id', $projetoId)
                    ->orWhereNull($this->getTable().'.projeto_id');
            });
        }
    }

    public static function getSelectedProjetoId(): ?int
    {
        return app()->bound('current_projeto_id')
            ? app('current_projeto_id')
            : null;
    }
}
