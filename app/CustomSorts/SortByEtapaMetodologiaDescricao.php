<?php

namespace App\CustomSorts;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Sorts\Sort;

class SortByEtapaMetodologiaDescricao implements Sort
{
    public function __invoke(Builder $query, bool $descending, string $property): void
    {
        $direction = $descending ? 'desc' : 'asc';

        $query->orderBy(
            \App\Models\Metodologia::select('descricao')
                ->whereColumn('metodologias.id', 'etapas.metodologia_id')
                ->limit(1),
            $direction
        );
    }
}
