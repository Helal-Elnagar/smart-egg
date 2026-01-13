---
description: Comprehensive project rules, architecture, and design patterns for Trae
globs: **/*.php, **/*.blade.php, **/*.js, **/*.json, **/*.md
---
# Trae Project Context & Rules

This document outlines the project structure, functionalities, API design, and admin dashboard standards for Trae to follow.

## 1. Project Architecture
- **Framework**: Laravel 12
- **Architecture**: Modular Monolith using `nwidart/laravel-modules`.
- **PHP Version**: 8.3+
- **Database**: MySQL

### File Structure
The project is organized into `Modules/`. Do not add code to the default `app/` directory unless it is a shared contract, trait, or service.

**Standard Module Structure:**
```
Modules/[ModuleName]/
├── app/
│   ├── Http/
│   │   ├── Controllers/       # Controllers
│   │   └── Requests/          # Form Requests (Grouped by Resource)
│   ├── Models/                # Eloquent Models
│   └── Providers/             # Service Providers
├── database/
│   ├── migrations/            # Database Migrations
│   └── seeders/               # Database Seeders
├── resources/
│   └── views/                 # Blade Views (Admin Dashboard)
├── routes/
│   ├── api.php                # API Routes
│   └── web.php                # Admin/Web Routes
└── tests/                     # Module-specific Tests
```

## 2. Admin Dashboard Design
The admin dashboard is built with Blade templates and Bootstrap.

### Standard CRUD Pattern
1.  **Controller**:
    - Must use `App\Traits\HasDataTable`.
    - `index()` method returns `handleDataTableRequest()`.
    - `store()` and `update()` methods use dedicated Form Requests.
    - `destroy()` uses `handleDelete()`.
    - `bulkDestroy()` uses `handleBulkDelete()`.

2.  **Views**:
    - **Layout**: `@extends('dashboard::layouts.master')`.
    - **Index**: Uses `<x-dashboard::data-table>` component.
    - **Table**: Located in `partials/table.blade.php`.
    - **Forms**: Separate `create.blade.php` and `edit.blade.php`.

3.  **Routes**:
    - Prefix: `tasawk`
    - Middleware: `['web', 'auth:dashboard']`
    - Name Prefix: `dashboard.`
    - Example: `Route::resource('client-reviews', ClientReviewController::class);`

4.  **Notifications**:
    - Use `noty()->success(__('Message'))` or `noty()->error(__('Message'))`.

## 3. API Design
APIs are consumed by mobile apps and frontend.

### Authentication
- **Mechanism**: Laravel Sanctum (Bearer Token).
- **Header**: `Authorization: Bearer {token}`.

### Response Format
All API responses must follow this JSON structure:
```json
{
  "success": true,
  "message": "Optional success message",
  "data": {
    "key": "value"
  },
  "meta": { ... } // For pagination
}
```
- Use `App\Traits\ApiResponseTrait` (if available) or standard response helpers.
- Use Eloquent API Resources for data transformation.

### Route Conventions
- **Prefix**: `api/` (automatically handled by `api.php`).
- **Versioning**: Use `v1/` prefix where applicable (check existing routes).
- **Naming**: kebab-case URLs (e.g., `/user/reset-password`).

## 4. Key Functionalities & Modules
- **Admin**: Core dashboard logic, layouts, and authentication.
- **User**: Customer management, profile, addresses.
- **Product**: Product catalog, categories, variations.
- **Order**: Order placement, tracking, delivery management.
- **Wallet**: Digital wallet system, deposits, withdrawals, transactions.
- **Cart**: Shopping cart logic, coupons.
- **GateWays**: Payment gateway integrations.

## 5. Coding Standards (Laravel Boost)
- **Strictness**: Follow Laravel 12 conventions.
- **Models**:
    - Use `casts()` method instead of `$casts` property.
    - Explicitly define `$fillable`.
- **Validation**:
    - ALWAYS use Form Request classes.
    - Separate `StoreRequest` and `UpdateRequest`.
    - Extend `App\Http\Requests\BasicAdminRequest` for dashboard forms.
- **Formatting**: Run `vendor/bin/pint` to format code.

## 6. Development Workflow
- **Creating a Module**: `php artisan module:make [Name]` (if alias exists) or manual creation following structure.
- **New CRUD**:
    1. Create Migration.
    2. Create Model (with Factory/Seeder).
    3. Create Controller (with `HasDataTable`).
    4. Create Requests (Store/Update).
    5. Create Views (Index, Table, Create, Edit).
    6. Add Route in `web.php`.
    7. Add Sidebar Item in `Modules/Dashboard/Resources/views/layouts/partials/sidebar.blade.php`.
    8. Run Permission Seeder.

