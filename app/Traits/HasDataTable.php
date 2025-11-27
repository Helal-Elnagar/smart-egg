<?php

namespace App\Traits;

use Illuminate\Http\Request;

trait HasDataTable
{
    /**
     * Handle AJAX table requests with search, filter, sort, and pagination
     *
     * @param  string  $modelClass  - Fully qualified model class name
     * @param  string  $viewPath  - Path to the table partial view
     * @param  string  $itemsKey  - Key name for items in view (default: 'items')
     * @param  array  $with  - Relationships to eager load
     * @param  callable|null  $queryCallback  - Optional callback to modify query before search
     * @return \Illuminate\Http\JsonResponse|\Illuminate\View\View
     */
    protected function handleDataTableRequest(
        Request $request,
        string $modelClass,
        string $viewPath,
        string $itemsKey = 'items',
        array $with = [],
        ?callable $queryCallback = null
    ) {
        // Build query with search
        $query = $modelClass::query();

        // Apply query callback if provided (e.g., for scopes like ->client())
        if ($queryCallback) {
            $query = $queryCallback($query);
        }

        // Eager load relationships if specified
        if (! empty($with)) {
            $query->with($with);
        }

        // Apply search scope
        $query->search($request->all());

        // Get pagination
        $perPage = (int) $request->get('per_page', 10);
        $items = $query->paginate($perPage)->appends($request->query());

        // Return AJAX response or view
        if ($request->ajax()) {
            $html = view($viewPath, [$itemsKey => $items])->render();

            return response()->json(['html' => $html]);
        }

        return view(str_replace('.partials.table', '.index', $viewPath), [$itemsKey => $items]);
    }

    /**
     * Handle bulk delete requests
     *
     * @param  callable|null  $queryCallback  Optional callback to apply scopes (e.g., ->delivery())
     * @return \Illuminate\Http\JsonResponse
     */
    protected function handleBulkDelete(Request $request, string $modelClass, ?callable $queryCallback = null)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json([
                'ok' => false,
                'message' => __('No Items Selected'),
            ], 400);
        }

        try {
            $query = $modelClass::query();

            // Apply query callback if provided (e.g., for scopes like ->delivery())
            if ($queryCallback) {
                $query = $queryCallback($query);
            }

            $query->whereIn('id', $ids)->delete();

            return response()->json([
                'ok' => true,
                'message' => __('Deleted Successfully'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'message' => __('Delete Failed'),
            ], 500);
        }
    }

    /**
     * Handle single delete request
     *
     * @param  int|string  $id
     * @param  callable|null  $queryCallback  Optional callback to apply scopes (e.g., ->delivery())
     * @return \Illuminate\Http\JsonResponse
     */
    protected function handleDelete($id, string $modelClass, ?callable $queryCallback = null)
    {
        try {
            $query = $modelClass::query();

            // Apply query callback if provided (e.g., for scopes like ->delivery())
            if ($queryCallback) {
                $query = $queryCallback($query);
            }

            $item = $query->find($id);

            if (! $item) {
                return response()->json([
                    'ok' => false,
                    'message' => __('No Items Selected'),
                ], 404);
            }

            $item->delete();

            return response()->json([
                'ok' => true,
                'message' => __('Deleted Successfully'),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'ok' => false,
                'message' => __('Delete Failed'),
            ], 500);
        }
    }
}
