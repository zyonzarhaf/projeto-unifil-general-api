<?php

namespace App\CustomSorts;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Sorts\Sort;

class SortByMetodologiaDescricao implements Sort
{
    public function __invoke(Builder $query, bool $descending, string $property): void
    {
        $direction = $descending ? 'DESC' : 'ASC';

        $query
            ->join('metodologias', $query->getModel()->getTable().'.metodologia_id', '=', 'metodologias.id')
            ->orderBy('metodologias.descricao', $direction);
    }
}
