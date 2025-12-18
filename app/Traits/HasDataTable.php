<?php

namespace App\Traits;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Builder;

trait HasDataTable
{
    /**
     * Handle AJAX table requests with search, filter, sort, and pagination
     *
     * @param  string  $modelClass
     * @param  string  $viewPath
     * @param  string  $itemsKey
     * @param  array   $with
     * @param  callable|null $queryCallback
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
        /** @var Builder $query */
        $query = $modelClass::query();

        // Apply query callback (WITHOUT return)
        if ($queryCallback) {
            $queryCallback($query);
        }

        // Eager load relationships
        if (! empty($with)) {
            $query->with($with);
        }

        // Apply search scope if exists
        if (method_exists($query->getModel(), 'scopeSearch')) {
            $query->search($request->all());
        }

        // Pagination
        $perPage = (int) $request->get('per_page', 10);
        $items = $query->paginate($perPage)->appends($request->query());

        // AJAX response
        if ($request->ajax()) {
            $html = view($viewPath, [$itemsKey => $items])->render();

            return response()->json([
                'html' => $html,
            ]);
        }

        // Normal view
        return view(
            str_replace('.partials.table', '.index', $viewPath),
            [$itemsKey => $items]
        );
    }

    /**
     * Handle bulk delete requests
     *
     * @param  Request $request
     * @param  string  $modelClass
     * @param  callable|null $queryCallback
     * @return \Illuminate\Http\JsonResponse
     */
    protected function handleBulkDelete(
        Request $request,
        string $modelClass,
        ?callable $queryCallback = null
    ) {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json([
                'ok' => false,
                'message' => __('No Items Selected'),
            ], 400);
        }

        try {
            /** @var Builder $query */
            $query = $modelClass::query();

            // Apply query callback
            if ($queryCallback) {
                $queryCallback($query);
            }

            $query->whereIn('id', $ids)->delete();

            return response()->json([
                'ok' => true,
                'message' => __('Deleted Successfully'),
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => __('Delete Failed'),
            ], 500);
        }
    }

    /**
     * Handle single delete request
     *
     * @param  int|string $id
     * @param  string $modelClass
     * @param  callable|null $queryCallback
     * @return \Illuminate\Http\JsonResponse
     */
    protected function handleDelete(
        $id,
        string $modelClass,
        ?callable $queryCallback = null
    ) {
        try {
            /** @var Builder $query */
            $query = $modelClass::query();

            // Apply query callback
            if ($queryCallback) {
                $queryCallback($query);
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
        } catch (\Throwable $e) {
            return response()->json([
                'ok' => false,
                'message' => __('Delete Failed'),
            ], 500);
        }
    }
}
