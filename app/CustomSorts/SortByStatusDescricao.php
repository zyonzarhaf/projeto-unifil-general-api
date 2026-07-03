<?php

namespace App\CustomSorts;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Sorts\Sort;

class SortByStatusDescricao implements Sort
{
    public function __invoke(Builder $query, bool $descending, string $property): void
    {
        $direction = $descending ? 'desc' : 'asc';

        $query->orderBy(
            \App\Models\Status::select('descricao')
                ->whereColumn('status.id', $query->getModel()->getTable().'.status_id')
                ->limit(1),
            $direction
        );
    }
}
