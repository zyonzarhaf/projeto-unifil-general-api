<?php

namespace App\Models\Traits;

use Illuminate\Database\Eloquent\Builder;

trait FiltersByProjeto
{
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
