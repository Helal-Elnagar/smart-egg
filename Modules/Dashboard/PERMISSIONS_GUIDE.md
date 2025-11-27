# Dashboard Permissions System Guide

## Overview

This dashboard implements a dynamic, route-based permission system that automatically generates permissions from route names and controls access to resources.

## Features

- ✅ **Automatic Permission Generation** - Permissions are automatically created from route names
- ✅ **Route-Based Access Control** - Middleware checks permissions based on current route
- ✅ **Dynamic Sidebar** - Menu items automatically hide if user lacks permission
- ✅ **Role Management** - Pre-configured roles with different permission levels
- ✅ **Blade Directives** - Easy permission checking in views
- ✅ **Super Admin** - Bypass all permission checks

## Installation & Setup

### 1. Run the Dashboard Seeder

```bash
php artisan module:seed Dashboard
```

This will:
- **PermissionSeeder**: Scan all dashboard routes and generate permissions
- **AdminSeeder**: Create test admin accounts with different roles

**Created Accounts:**
- **Super Admin**: `admin@admin.com` / `password`
- **Admin**: `admin.user@admin.com` / `password`
- **Moderator**: `moderator@admin.com` / `password`
- **Viewer**: `viewer@admin.com` / `password`

### 2. Run Individual Seeders (Optional)

```bash
# Run only permission seeder
php artisan module:seed Dashboard --class=PermissionSeeder

# Run only admin seeder
php artisan module:seed Dashboard --class=AdminSeeder
```

### 3. Manually Assign Roles to Admins

```bash
# In tinker
$admin = Admin::find(1);
$admin->assignRole('super-admin');
```

## Permission Naming Convention

Permissions follow the pattern: `{resource}.{action}`

### CRUD Actions Mapping

| Route Action | Permission Action |
|-------------|------------------|
| index       | view             |
| show        | view             |
| create      | create           |
| store       | create           |
| edit        | edit             |
| update      | edit             |
| destroy     | delete           |
| bulkDestroy | delete           |

### Examples

| Route Name | Permission Name |
|-----------|----------------|
| dashboard.users.index | users.view |
| dashboard.users.create | users.create |
| dashboard.users.edit | users.edit |
| dashboard.users.destroy | users.delete |
| dashboard.roles.index | roles.view |
| dashboard.admins.store | admins.create |

## Default Roles

### Super Admin
- Has access to **everything**
- Bypasses all permission checks
- Cannot be restricted

### Admin
- Can manage most resources
- **Cannot** manage roles
- **Cannot** manage admins

### Moderator
- Can **view**, **create**, and **edit** resources
- **Cannot delete** resources
- **Cannot** manage roles or admins

### Viewer
- Can only **view** resources
- **Cannot** create, edit, or delete
- Read-only access

## Usage in Code

### In Controllers

```php
// Check if user can access a route
if (auth('dashboard')->user()->canAccessRoute('dashboard.users.index')) {
    // User has permission
}

// Check specific resource permissions
if (auth('dashboard')->user()->canView('users')) {
    // User can view users
}

if (auth('dashboard')->user()->canCreate('users')) {
    // User can create users
}

if (auth('dashboard')->user()->canEdit('users')) {
    // User can edit users
}

if (auth('dashboard')->user()->canDelete('users')) {
    // User can delete users
}
```

### In Blade Views

#### Check Route Access
```blade
@canAccessRoute('dashboard.users.index')
    <a href="{{ route('dashboard.users.index') }}">Users</a>
@endcanAccessRoute
```

#### Check Resource Permissions
```blade
@canViewResource('users')
    <!-- Show users list -->
@endcanViewResource

@canCreateResource('users')
    <a href="{{ route('dashboard.users.create') }}" class="btn btn-primary">
        Create User
    </a>
@endcanCreateResource

@canEditResource('users')
    <a href="{{ route('dashboard.users.edit', $user->id) }}" class="btn btn-warning">
        Edit
    </a>
@endcanEditResource

@canDeleteResource('users')
    <button class="btn btn-danger delete-btn">Delete</button>
@endcanDeleteResource
```

#### Check Super Admin
```blade
@isSuperAdmin
    <!-- Only visible to super admins -->
    <a href="{{ route('dashboard.settings') }}">System Settings</a>
@endisSuperAdmin
```

### In Sidebar

The sidebar automatically hides menu items based on permissions:

```blade
@canViewResource('users')
<li class="nav-item">
    <a href="{{ route('dashboard.users.index') }}" class="nav-link">
        <i class="bi bi-people"></i>
        <span>Users</span>
    </a>
</li>
@endcanViewResource
```

## Middleware

The `CheckRoutePermission` middleware is automatically applied to all dashboard routes.

### Excluded Routes

These routes are accessible to all authenticated admins:
- `dashboard.index` - Dashboard home
- `dashboard.notifications` - Notifications
- `dashboard.settings` - Settings
- `dashboard.profile` - User profile
- `dashboard.logout` - Logout
- `dashboard.locale` - Language switcher

### Custom Exclusions

To exclude additional routes, edit `Modules/Dashboard/app/Http/Middleware/CheckRoutePermission.php`:

```php
$excludedRoutes = [
    'dashboard.index',
    'dashboard.notifications',
    'dashboard.your-custom-route', // Add here
];
```

## Managing Permissions

### Create Custom Permission

```php
use Spatie\Permission\Models\Permission;

Permission::create([
    'name' => 'custom-action',
    'guard_name' => 'dashboard'
]);
```

### Assign Permission to Role

```php
use Spatie\Permission\Models\Role;

$role = Role::findByName('admin', 'dashboard');
$role->givePermissionTo('users.view');
$role->givePermissionTo('users.create');
```

### Assign Permission to Admin

```php
$admin = Admin::find(1);
$admin->givePermissionTo('users.delete');
```

### Sync Permissions

```php
// Replace all permissions with new set
$role->syncPermissions(['users.view', 'users.create', 'users.edit']);
```

### Remove Permission

```php
$role->revokePermissionTo('users.delete');
$admin->revokePermissionTo('users.delete');
```

## Adding New Resources

When you add a new resource route, permissions are automatically generated when you run the seeder:

```bash
# Add new route in routes/web.php
Route::resource('products', ProductController::class);

# Re-run the seeder to generate permissions
php artisan module:seed Dashboard --class=PermissionSeeder
```

This will create:
- `products.view`
- `products.create`
- `products.edit`
- `products.delete`

## Troubleshooting

### Permissions Not Working

1. **Clear cache:**
```bash
php artisan optimize:clear
```

2. **Re-run seeder:**
```bash
php artisan module:seed Dashboard --class=PermissionSeeder
```

3. **Check role assignment:**
```php
$admin = Admin::find(1);
dd($admin->roles); // Should show assigned roles
dd($admin->permissions); // Should show permissions
```

### Sidebar Items Not Hiding

1. Make sure you're using the correct Blade directive
2. Check that the resource name matches the route prefix
3. Verify the admin has the correct role assigned

### Access Denied Errors

1. Check if the route is in the excluded list
2. Verify the admin has the required permission
3. Check if the permission exists in the database

## Best Practices

1. **Always use super-admin for development** - Avoid permission issues during development
2. **Test with limited roles** - Create test admins with different roles to verify permissions
3. **Re-run seeder after route changes** - Keep permissions in sync with routes
4. **Use Blade directives in views** - Hide UI elements users can't access
5. **Document custom permissions** - Keep track of any manually created permissions

## Security Notes

- Super admin role bypasses all checks - assign carefully
- Permissions are checked on every request via middleware
- Sidebar hiding is UI-only - middleware enforces actual access control
- Always check permissions in both views AND controllers

