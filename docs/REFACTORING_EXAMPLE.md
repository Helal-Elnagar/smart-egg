# Refactoring Example: Categories Module

This document shows a complete before/after example of refactoring the Categories module to use the new Data Table system.

---

## BEFORE: Old Implementation

### Model (Category.php)

```php
<?php

namespace Modules\Dashboard\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'parent_id', 'is_active'];

    // Custom search scope - 40+ lines
    public function scopeSearch($query, array $filters = [])
    {
        $q = $filters['q'] ?? null;
        if ($q) {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%$q%");
            });
        }

        if (isset($filters['status']) && $filters['status'] !== '') {
            $status = $filters['status'];
            if ($status === 'نشط' || $status === 'active') {
                $query->where('is_active', true);
            } elseif ($status === 'غير نشط' || $status === 'inactive') {
                $query->where('is_active', false);
            }
        }

        if (!empty($filters['date_from'])) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }
        if (!empty($filters['date_to'])) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        return $query;
    }
}
```

### Controller (CategoryController.php)

```php
public function index(Request $request)
{
    if ($request->ajax()) {
        $query = Category::query()->with('parent')->search($request->all());

        // Sorting - 10 lines
        $sortBy = $request->get('sort_by', 'id');
        $sortDir = $request->get('sort_dir', 'desc') === 'asc' ? 'asc' : 'desc';
        $allowedSort = ['id', 'name', 'is_active', 'created_at'];
        if (!in_array($sortBy, $allowedSort, true)) {
            $sortBy = 'id';
        }
        $query->orderBy($sortBy, $sortDir);

        // Pagination - 5 lines
        $perPage = (int) $request->get('per_page', 10);
        $items = $query->paginate($perPage)->appends($request->query());

        $html = view('dashboard::categories.partials.table', compact('items'))->render();
        return response()->json(['html' => $html]);
    }

    // Non-AJAX - 5 lines
    $items = Category::query()->search($request->all())
        ->orderBy('id', 'desc')
        ->paginate((int) $request->get('per_page', 10))
        ->appends($request->query());

    return view('dashboard::categories.index', compact('items'));
}

public function destroy($id)
{
    $item = Category::find($id);
    if (!$item) {
        return response()->json(['ok' => false, 'message' => 'القسم غير موجود'], 404);
    }
    $item->delete();
    return response()->json(['ok' => true]);
}
```

### View (index.blade.php) - 162 lines of JavaScript!

```blade
@extends('dashboard::layouts.master')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="mb-3">
            @include('dashboard::shared.filters', [
                'prefix' => 'categories',
                'statusOptions' => $statusOptions,
            ])
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <!-- ... -->
            </div>
            <div id="categories-table-wrapper" class="p-3 pt-0">
                @include('dashboard::categories.partials.table', ['items' => $items])
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@include('dashboard::shared.delete_js')
<script>
  // 162 lines of duplicate JavaScript code!
  (function(){
    const route = @json(route('dashboard.categories.index'));
    const $wrapper = document.getElementById('categories-table-wrapper');
    const $search = document.getElementById('categories-search');
    // ... 150+ more lines
  })();
</script>
@endpush
```

**Total Lines:** ~250+ lines across Model, Controller, and View

---

## AFTER: New Implementation

### Model (Category.php)

```php
<?php

namespace Modules\Dashboard\Models;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use Searchable;

    protected $fillable = ['name', 'parent_id', 'is_active'];

    // Define searchable fields
    protected $searchableFields = ['name'];
    
    // Define sortable columns
    protected $sortableColumns = ['id', 'name', 'is_active', 'created_at'];

    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }
}
```

### Controller (CategoryController.php)

```php
<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Dashboard\Models\Category;

class CategoryController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Category::class,
            'dashboard::categories.partials.table',
            'items',
            ['parent'] // Eager load parent relationship
        );
    }

    public function destroy($id)
    {
        return $this->handleDelete($id, Category::class);
    }
}
```

### View (index.blade.php)

```blade
@extends('dashboard::layouts.master')

@section('title', 'Categories')

@section('breadcrumb')
    <li class="breadcrumb-item active">Categories</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.categories.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Add Category
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.categories.index') }}"
    prefix="categories"
    title="Categories List"
    icon="bi-folder"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => 'Search',
            'placeholder' => 'Search by name...'
        ],
        'is_active' => [
            'type' => 'select',
            'label' => 'Status',
            'options' => [
                '' => 'All',
                '1' => 'Active',
                '0' => 'Inactive'
            ]
        ]
    ]"
>
    @include('dashboard::categories.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
```

**Total Lines:** ~60 lines across Model, Controller, and View

---

## Comparison

| Aspect | Before | After | Reduction |
|--------|--------|-------|-----------|
| **Model** | 40 lines | 10 lines | **75%** |
| **Controller** | 45 lines | 15 lines | **67%** |
| **View** | 180 lines | 35 lines | **81%** |
| **Total** | 265 lines | 60 lines | **77%** |

---

## Benefits

✅ **Less Code** - 77% reduction in code  
✅ **Consistency** - All tables behave the same way  
✅ **Maintainability** - Fix bugs once, all tables benefit  
✅ **Readability** - Clear, declarative configuration  
✅ **Flexibility** - Easy to customize per table  
✅ **Type Safety** - Trait-based approach with IDE support  
✅ **Performance** - Optimized queries with eager loading  

---

## Next Steps

1. Add `Searchable` trait to your model
2. Add `HasDataTable` trait to your controller
3. Replace index view with `<x-dashboard::data-table>` component
4. Test all functionality
5. Remove old code

That's it! 🎉

