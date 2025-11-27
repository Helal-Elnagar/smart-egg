<?php

namespace Modules\Landing\App\Models;

use Illuminate\Database\Eloquent\Model;

class ClientReview extends Model
{
    protected $fillable = [
        'name',
        'body',
        'image',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    /**
     * Search scope for filtering client reviews
     */
    public function scopeSearch($query, $searchArray = [])
    {
        // Ensure searchArray is an array
        $searchArray = is_array($searchArray) ? $searchArray : [];

        // Handle general search query (q parameter)
        $search = $searchArray['search'] ?? $searchArray['q'] ?? null;
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('body', 'like', '%'.$search.'%');
            });
        }

        // Handle is_active filter
        if (isset($searchArray['is_active']) && $searchArray['is_active'] !== '') {
            $query->where('is_active', (bool) $searchArray['is_active']);
        }

        // Handle date filters
        if (! empty($searchArray['date_from']) || ! empty($searchArray['created_at_min'])) {
            $dateFrom = $searchArray['date_from'] ?? $searchArray['created_at_min'];
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if (! empty($searchArray['date_to']) || ! empty($searchArray['created_at_max'])) {
            $dateTo = $searchArray['date_to'] ?? $searchArray['created_at_max'];
            $query->whereDate('created_at', '<=', $dateTo);
        }

        // Handle sorting
        $sortBy = $searchArray['sort_by'] ?? 'sort_order';
        $sortOrder = $searchArray['sort_order'] ?? 'asc';

        if (in_array($sortBy, ['id', 'name', 'sort_order', 'created_at'])) {
            if ($sortBy === 'sort_order') {
                $query->orderByRaw('COALESCE(sort_order, 999999), id DESC');
            } else {
                $query->orderBy($sortBy, $sortOrder);
            }
        }

        return $query;
    }
}
