<?php

namespace Modules\Dashboard\Filters;

class RegionFilter
{
    public static function apply($query, array $filters = [])
    {
        if ($q = $filters['q'] ?? null) {
            $query->where(function ($s) use ($q) {
                $s->where('id', 'like', '%'.$q.'%');
            });
        }
        if (isset($filters['name'])) {
            $query->where('name', 'like', '%'.$filters['name'].'%');
        }

        return $query;
    }
}
