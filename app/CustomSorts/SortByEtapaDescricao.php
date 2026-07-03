<?php

namespace App\CustomSorts;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Sorts\Sort;

class SortByEtapaDescricao implements Sort
{
    public function __invoke(Builder $query, bool $descending, string $property): void
    {
        $direction = $descending ? 'desc' : 'asc';

        $query->orderBy(
            \App\Models\Etapa::select('descricao')
                ->whereColumn('etapas.id', 'tarefas.etapa_id')
                ->limit(1),
            $direction
        );
    }
}
