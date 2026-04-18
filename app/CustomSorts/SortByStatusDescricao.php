<?php

namespace App\CustomSorts;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Sorts\Sort;

class SortByStatusDescricao implements Sort
{
    public function __invoke(Builder $query, bool $descending, string $property): void
    {
        $direction = $descending ? 'DESC' : 'ASC';

        $query
            ->join('status', $query->getModel()->getTable().'.status_id', '=', 'status.id')
            ->orderBy('status.descricao', $direction);
    }
}
