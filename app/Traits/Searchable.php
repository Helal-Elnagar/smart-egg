<?php

namespace App\Traits;

trait Searchable
{
    /**
     * Universal search scope for filtering, sorting, and date ranges
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param array $searchArray
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeSearch($query, $searchArray = [])
    {
        // Ensure searchArray is an array
        $searchArray = is_array($searchArray) ? $searchArray : [];

        // Get searchable fields from model property or use default
        $searchableFields = property_exists($this, 'searchableFields') 
            ? $this->searchableFields 
            : ['name'];

        // Get date field for filtering (default: created_at)
        $dateField = property_exists($this, 'searchDateField') 
            ? $this->searchDateField 
            : 'created_at';

        // Apply search filters
        $query->where(function ($q) use ($searchArray, $searchableFields, $dateField) {
            // Handle general search query (q parameter)
            if (!empty($searchArray['q'])) {
                $searchTerm = $searchArray['q'];
                $q->where(function ($subQuery) use ($searchableFields, $searchTerm) {
                    foreach ($searchableFields as $field) {
                        $subQuery->orWhere($field, 'like', "%{$searchTerm}%");
                    }
                });
            }

            // Handle specific field searches
            foreach ($searchArray as $key => $value) {
                // Skip empty values and special keys
                if (is_null($value) || $value === '' || in_array($key, ['q', 'sort_by', 'sort_dir', 'per_page', 'page', 'order'])) {
                    continue;
                }

                // Handle date range filters
                if ($key === 'date_from' || $key === 'created_at_min') {
                    $q->whereDate($dateField, '>=', $value);
                } elseif ($key === 'date_to' || $key === 'created_at_max') {
                    $q->whereDate($dateField, '<=', $value);
                }
                // Handle foreign key exact matches (fields ending with _id or _type)
                elseif (str_contains($key, '_id') || str_contains($key, '_type')) {
                    $q->where($key, $value);
                }
                // Handle status/boolean fields
                elseif ($key === 'status' || $key === 'is_active') {
                    if ($value === 'active' || $value === 'نشط' || $value === '1') {
                        $q->where('is_active', true);
                    } elseif ($value === 'inactive' || $value === 'غير نشط' || $value === '0') {
                        $q->where('is_active', false);
                    }
                    // add by alsayed for transaction status task
                    else{
                        $q->where('status', $value);
                    }
                }
                // Handle LIKE searches for other fields
                elseif (in_array($key, $searchableFields)) {
                    $q->where($key, 'like', "%{$value}%");
                }
            }
        });

        // Handle sorting
        $sortBy = $searchArray['sort_by'] ?? 'id';
        $sortDir = ($searchArray['sort_dir'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        
        // Alternative order parameter support
        if (isset($searchArray['order'])) {
            $sortDir = strtolower($searchArray['order']) === 'asc' ? 'asc' : 'desc';
        }

        // Get allowed sort columns from model property or use default
        $allowedSort = property_exists($this, 'sortableColumns') 
            ? $this->sortableColumns 
            : ['id', 'name', 'created_at', 'updated_at'];

        // Validate sort column
        if (!in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'id';
        }

        return $query->orderBy($sortBy, $sortDir);
    }

    /**
     * Scope for active records only
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for inactive records only
     * 
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }
}

