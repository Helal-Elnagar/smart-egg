# Data Table Component - Usage Guide

## Overview

This guide explains how to use the new universal Data Table system that simplifies CRUD operations across the dashboard.

## Components

1. **Searchable Trait** (`app/Traits/Searchable.php`) - Universal search scope for models
2. **HasDataTable Trait** (`app/Traits/HasDataTable.php`) - Controller helper methods
3. **DataTable Blade Component** (`Modules/Dashboard/resources/views/components/data-table.blade.php`)
4. **DataTable JavaScript** (`public/dashboard/js/data-table.js`)

---

## Step 1: Add Searchable Trait to Model

```php
<?php

namespace App\Models;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use Searchable;

    /**
     * Fields that can be searched with LIKE queries
     * @var array
     */
    protected $searchableFields = ['name', 'description', 'sku'];

    /**
     * Columns that can be used for sorting
     * @var array
     */
    protected $sortableColumns = ['id', 'name', 'price', 'is_active', 'created_at'];

    /**
     * Date field for date range filtering (optional, defaults to 'created_at')
     * @var string
     */
    protected $searchDateField = 'created_at';
}
```

---

## Step 2: Update Controller

### Option A: Using HasDataTable Trait (Recommended)

```php
<?php

namespace Modules\Dashboard\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Product::class,
            'dashboard::products.partials.table',
            'items',
            ['category', 'brand'] // Eager load relationships
        );
    }

    public function destroy($id)
    {
        return $this->handleDelete($id, Product::class);
    }

    public function bulkDelete(Request $request)
    {
        return $this->handleBulkDelete($request, Product::class);
    }
}
```

### Option B: Manual Implementation

```php
public function index(Request $request)
{
    $query = Product::query()->with(['category', 'brand']);
    
    // Apply search scope
    $query->search($request->all());

    // Pagination
    $perPage = (int) $request->get('per_page', 10);
    $items = $query->paginate($perPage)->appends($request->query());

    // AJAX response
    if ($request->ajax()) {
        $html = view('dashboard::products.partials.table', compact('items'))->render();
        return response()->json(['html' => $html]);
    }

    return view('dashboard::products.index', compact('items'));
}
```

---

## Step 3: Create Index View

```blade
@extends('dashboard::layouts.master')

@section('title', 'Products')

@section('breadcrumb')
    <li class="breadcrumb-item active">Products</li>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.products.index') }}"
    prefix="products"
    title="Product List"
    icon="bi-box-seam"
    createRoute="{{ route('dashboard.products.create') }}"
    createLabel="Add Product"
    deleteRoute="{{ route('dashboard.products.bulkDelete') }}"
    :dateFilter="true"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => 'Search',
            'placeholder' => 'Search by name, SKU...'
        ],
        'category_id' => [
            'type' => 'select',
            'label' => 'Category',
            'options' => [
                '' => 'All Categories',
                ...$categories->pluck('name', 'id')->toArray()
            ]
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
    @include('dashboard::products.partials.table', ['items' => $items])
</x-dashboard::data-table>
@endsection
```

---

## Step 4: Create Table Partial

```blade
{{-- resources/views/products/partials/table.blade.php --}}

<div class="table-responsive">
    <table class="table table-striped table-hover align-middle mb-0" id="products-table">
        <thead>
            <tr>
                <th><input type="checkbox" id="select-all" /></th>
                <th data-key="id" data-sortable="1">
                    ID
                    <span class="sort-icons">
                        <a href="#" class="sort-asc">↑</a>
                        <a href="#" class="sort-desc">↓</a>
                    </span>
                </th>
                <th data-key="name" data-sortable="1">Name</th>
                <th>Category</th>
                <th data-key="price" data-sortable="1">Price</th>
                <th data-key="is_active" data-sortable="1">Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
                <tr>
                    <td><input type="checkbox" class="row-select" value="{{ $item->id }}" /></td>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->name }}</td>
                    <td>{{ $item->category->name ?? '-' }}</td>
                    <td>${{ number_format($item->price, 2) }}</td>
                    <td>
                        <span class="badge bg-{{ $item->is_active ? 'success' : 'danger' }}">
                            {{ $item->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('dashboard.products.edit', $item->id) }}" class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button class="btn btn-sm btn-danger delete-one-btn" data-id="{{ $item->id }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No products found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{ $items->links() }}
```

---

## Features

### Automatic Search Handling

The `Searchable` trait automatically handles:

- **General search** (`q` parameter) - Searches across all `searchableFields`
- **Field-specific search** - Direct field filtering
- **Foreign key filters** - Exact match for fields ending with `_id`
- **Status filters** - Handles `is_active` and `status` fields
- **Date range filters** - `date_from`, `date_to`, `created_at_min`, `created_at_max`
- **Sorting** - `sort_by` and `sort_dir` parameters
- **Pagination** - `per_page` and `page` parameters

### Example Requests

```
GET /products?q=laptop
GET /products?category_id=5&is_active=1
GET /products?date_from=2024-01-01&date_to=2024-12-31
GET /products?sort_by=price&sort_dir=asc&per_page=50
```

---

## Migration Guide

### Before (Old Way)

**Model:**
```php
public function scopeSearch($query, array $filters = [])
{
    $q = $filters['q'] ?? null;
    if ($q) {
        $query->where('name', 'like', "%$q%");
    }
    // ... 50 more lines of filtering logic
}
```

**Controller:**
```php
public function index(Request $request)
{
    if ($request->ajax()) {
        $query = Product::query()->search($request->all());
        // ... 30 more lines
    }
    // ... 20 more lines
}
```

**View:**
```blade
{{-- 200+ lines of custom filter HTML and JavaScript --}}
```

### After (New Way)

**Model:**
```php
use Searchable;

protected $searchableFields = ['name', 'sku'];
protected $sortableColumns = ['id', 'name', 'price'];
```

**Controller:**
```php
use HasDataTable;

public function index(Request $request)
{
    return $this->handleDataTableRequest($request, Product::class, 'dashboard::products.partials.table');
}
```

**View:**
```blade
<x-dashboard::data-table ... />
```

**Result:** ~90% code reduction!

---

## Advanced Usage

See the next section for advanced customization options...

