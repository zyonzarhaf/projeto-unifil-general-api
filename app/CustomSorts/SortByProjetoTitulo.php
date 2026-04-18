<?php

namespace App\CustomSorts;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Sorts\Sort;

class SortByProjetoTitulo implements Sort
{
    public function __invoke(Builder $query, bool $descending, string $property): void
    {
        $direction = $descending ? 'DESC' : 'ASC';

        $query
            ->join('projetos', $query->getModel()->getTable().'.projeto_id', '=', 'projetos.id')
            ->orderBy('projetos.titulo', $direction);
    }
}
