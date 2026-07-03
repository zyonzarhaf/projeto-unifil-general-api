<?php

namespace App\CustomFilters;

use Illuminate\Database\Eloquent\Builder;
use Spatie\QueryBuilder\Filters\Filter;

class DateFilter implements Filter
{
    public function __invoke(Builder $query, mixed $value, string $property): void
    {
        if (is_array($value)) {
            $query->whereBetween($property, [$value[0], $value[1]]);
        } else {
            $query->where($property, $value);
        }
    }
}
