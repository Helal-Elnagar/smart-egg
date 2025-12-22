<?php

namespace Modules\Dashboard\Filters;

class CountryFilter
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
        if (isset($filters['key'])) {
            $query->where('key', 'like', '%'.$filters['key'].'%');
        }
        if (isset($filters['currency'])) {
            $query->where('currency', 'like', '%'.$filters['currency'].'%');
        }
        if (isset($filters['currency_code'])) {
            $query->where('currency_code', 'like', '%'.$filters['currency_code'].'%');
        }
        if (isset($filters['iso2'])) {
            $query->where('iso2', 'like', '%'.$filters['iso2'].'%');
        }
        if (isset($filters['iso3'])) {
            $query->where('iso3', 'like', '%'.$filters['iso3'].'%');
        }
        if (isset($filters['flag'])) {
            $query->where('flag', 'like', '%'.$filters['flag'].'%');
        }

        return $query;
    }
}
