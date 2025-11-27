# CRUD Structure Guide

This document outlines the standard CRUD structure used in this Laravel application.

## Directory Structure

```
Modules/[ModuleName]/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   └── [ResourceName]Controller.php
│   │   └── Requests/
│   │       └── [ResourceName]/
│   │           ├── StoreRequest.php
│   │           └── UpdateRequest.php
│   └── Models/
│       └── [ResourceName].php
├── database/
│   └── migrations/
│       └── [timestamp]_create_[table_name]_table.php
└── resources/
    └── views/
        └── [resource-name]/
            ├── index.blade.php
            ├── create.blade.php
            ├── edit.blade.php
            └── partials/
                └── table.blade.php
```

## 1. Migration

**Location:** `Modules/[ModuleName]/database/migrations/`

**Example:** `2025_11_27_095404_create_client_reviews_table.php`

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('client_reviews', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('body');
            $table->string('image')->nullable();
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('client_reviews');
    }
};
```

## 2. Model

**Location:** `Modules/[ModuleName]/app/Models/`

**Example:** `ClientReview.php`

```php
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
}
```

## 3. Form Requests

**Location:** `Modules/[ModuleName]/app/Http/Requests/[ResourceName]/`

### StoreRequest.php

```php
<?php

namespace Modules\Landing\App\Http\Requests\ClientReviews;

use App\Http\Requests\BasicAdminRequest;

class StoreRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:1000'],
            'image' => ['required', 'image', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
```

### UpdateRequest.php

```php
<?php

namespace Modules\Landing\App\Http\Requests\ClientReviews;

use App\Http\Requests\BasicAdminRequest;

class UpdateRequest extends BasicAdminRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:1000'],
            'image' => ['nullable', 'image', 'max:2048'], // nullable on update
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }
}
```

## 4. Controller

**Location:** `Modules/[ModuleName]/app/Http/Controllers/`

**Example:** `ClientReviewController.php`

```php
<?php

namespace Modules\Landing\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Landing\App\Http\Requests\ClientReviews\StoreRequest;
use Modules\Landing\App\Http\Requests\ClientReviews\UpdateRequest;
use Modules\Landing\App\Models\ClientReview;

class ClientReviewController extends Controller
{
    use HasDataTable;

    /**
     * Resource index page with DataTable
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            ClientReview::class,
            'landing::client-reviews.partials.table',
            'reviews',
            [], // Eager loading relationships
            function ($query) {
                // Custom query modifications
                return $query->orderByRaw('COALESCE(sort_order, 999999), id DESC');
            }
        );
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('landing::client-reviews.create');
    }

    /**
     * Show edit form
     */
    public function edit($id)
    {
        $clientReview = ClientReview::findOrFail($id);

        return view('landing::client-reviews.edit', compact('clientReview'));
    }

    /**
     * Store a new resource
     */
    public function store(StoreRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;

        // Handle file upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('reviews', 'public');
            $data['image'] = $path;
        }

        ClientReview::create($data);

        noty()->success(__('Review created successfully'));

        return to_route('dashboard.client-reviews.index');
    }

    /**
     * Update an existing resource
     */
    public function update(UpdateRequest $request, $id)
    {
        $clientReview = ClientReview::findOrFail($id);
        $data = $request->validated();

        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }

        // Handle file upload
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $path = $file->store('reviews', 'public');
            $data['image'] = $path;
        }

        $clientReview->update($data);

        noty()->success(__('Review updated successfully'));

        return to_route('dashboard.client-reviews.index');
    }

    /**
     * Delete single resource (AJAX)
     */
    public function destroy($id)
    {
        return $this->handleDelete($id, ClientReview::class);
    }

    /**
     * Bulk delete resources (AJAX)
     */
    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, ClientReview::class);
    }
}
```

## 5. Routes

**Location:** `Modules/[ModuleName]/routes/web.php`

```php
Route::middleware(['web', 'auth:dashboard'])->prefix('tasawk')->name('dashboard.')->group(function () {
    Route::resource('client-reviews', ClientReviewController::class)->except(['show']);
});
```

## 6. Views

### index.blade.php

**Location:** `Modules/[ModuleName]/resources/views/[resource-name]/index.blade.php`

```blade
@extends('dashboard::layouts.master')

@section('title', __('Client Reviews List'))

@section('breadcrumb')
    <li class="breadcrumb-item">
        <a href="{{ route('dashboard.client-reviews.index') }}" class="text-decoration-none">{{ __('Client Reviews') }}</a>
    </li>
    <li class="breadcrumb-item active">{{ __('List') }}</li>
@endsection

@section('page-tools')
    <a href="{{ route('dashboard.client-reviews.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i>
        {{ __('Add New') }}
    </a>
@endsection

@section('content')
<x-dashboard::data-table
    route="{{ route('dashboard.client-reviews.index') }}"
    prefix="reviews"
    title="{{ __('Client Reviews List') }}"
    icon="bi-chat-quote"
    :searchFields="[
        'q' => [
            'type' => 'text',
            'label' => __('Search'),
            'placeholder' => __('Search Placeholder')
        ],
        'is_active' => [
            'type' => 'select',
            'label' => __('Status'),
            'options' => [
                '' => __('All'),
                '1' => __('Active'),
                '0' => __('Inactive')
            ]
        ]
    ]"
>
    @include('landing::client-reviews.partials.table', ['reviews' => $reviews])
</x-dashboard::data-table>
@endsection
```

### partials/table.blade.php

**Location:** `Modules/[ModuleName]/resources/views/[resource-name]/partials/table.blade.php`

```blade
<div class="table-responsive">
    <table class="table table-hover align-middle">
        <thead class="table-light">
            <tr>
                <th style="width: 40px;">
                    <input type="checkbox" class="form-check-input" id="select-all">
                </th>
                <th>{{ __('ID') }}</th>
                <th>{{ __('Name') }}</th>
                <th>{{ __('Status') }}</th>
                <th style="width: 120px;">{{ __('Actions') }}</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reviews as $review)
            <tr>
                <td>
                    <input type="checkbox" class="form-check-input row-checkbox" value="{{ $review->id }}">
                </td>
                <td>{{ $review->id }}</td>
                <td>{{ $review->name }}</td>
                <td>
                    <span class="badge bg-{{ $review->is_active ? 'success' : 'secondary' }}">
                        {{ $review->is_active ? __('Active') : __('Inactive') }}
                    </span>
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="{{ route('dashboard.client-reviews.edit', $review->id) }}" 
                           class="btn btn-sm btn-primary" title="{{ __('Edit') }}">
                            <i class="bi bi-pencil"></i>
                        </a>
                        <button type="button" class="btn btn-sm btn-danger delete-btn" 
                                data-id="{{ $review->id }}" title="{{ __('Delete') }}">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="text-center py-4">
                    <i class="bi bi-inbox fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted mb-0">{{ __('No Data Available') }}</p>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
```

### create.blade.php

```blade
@extends('dashboard::layouts.master')

@section('title', __('Add Client Review'))

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">{{ __('Add Client Review') }}</h3>
                </div>

                <form action="{{ route('dashboard.client-reviews.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">{{ __('Name') }} <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_active" class="form-check-input" id="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    {{ __('Is Active') }}
                                </label>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save"></i> {{ __('Save') }}
                        </button>
                        <a href="{{ route('dashboard.client-reviews.index') }}" class="btn btn-secondary">
                            <i class="bi bi-arrow-left"></i> {{ __('Back') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
```

### edit.blade.php

Similar to create.blade.php but with:
- `@method('PUT')` in the form
- Pre-filled values: `value="{{ old('name', $clientReview->name) }}"`
- Route: `route('dashboard.client-reviews.update', $clientReview)`

## 7. Sidebar Menu

**Location:** `Modules/Dashboard/Resources/views/layouts/partials/sidebar.blade.php`

```blade
@canViewResource('client-reviews')
@routeExists('dashboard.client-reviews.index')
<li class="nav-item">
    <a href="{{ route('dashboard.client-reviews.index') }}" class="nav-link text-white {{ request()->routeIs('dashboard.client-reviews.*') ? 'active bg-white bg-opacity-10 rounded' : '' }}">
        <i class="bi bi-chat-quote"></i>
        <span class="me-2">@lang('Client Reviews')</span>
    </a>
</li>
@endrouteExists
@endcanViewResource
```

## 8. Permissions

Permissions are auto-generated by the `PermissionSeeder` based on routes:

```bash
php artisan db:seed --class="Modules\Admin\Database\Seeders\PermissionSeeder"
```

Generated permissions:
- `client-reviews.view` (from index/show routes)
- `client-reviews.create` (from create/store routes)
- `client-reviews.edit` (from edit/update routes)
- `client-reviews.delete` (from destroy route)

## Key Features

1. **HasDataTable Trait**: Provides AJAX pagination, search, and filtering
2. **BasicAdminRequest**: Base request class with authorization
3. **Separate Store/Update Requests**: Different validation rules for create and update
4. **File Upload Pattern**: Store files in `storage/app/public/[folder]`
5. **Boolean Handling**: Convert checkboxes to boolean values
6. **Bulk Delete**: Support for deleting multiple records via AJAX
7. **Noty Notifications**: User-friendly success/error messages
8. **Route Model Binding**: Use `$id` parameter instead of automatic binding for consistency

## Best Practices

1. Always use `to_route()` instead of `redirect()->route()`
2. Use `findOrFail()` for single record retrieval
3. Handle file uploads before creating/updating records
4. Cast boolean fields explicitly
5. Use translation keys for all user-facing text
6. Follow the directory structure consistently
7. Use Pint for code formatting: `vendor/bin/pint Modules/[ModuleName]/app`
