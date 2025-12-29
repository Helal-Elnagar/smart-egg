<?php

namespace Modules\Admin\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Route;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $routes = $this->getDashboardRoutes();
        $permissions = $this->generatePermissionsFromRoutes($routes);
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'dashboard']);
        }

        $superAdminRole = Role::firstOrCreate(['name' => 'super-admin', 'guard_name' => 'dashboard']);
        $superAdminRole->syncPermissions(Permission::where('guard_name', 'dashboard')->get());

        $this->createDefaultRoles();
    }

    protected function getDashboardRoutes(): array
    {
        $routes = [];
        foreach (Route::getRoutes() as $route) {
            $name = $route->getName();
            if ($name && (str_starts_with($name, 'dashboard.')
                    || str_starts_with($name, 'product.')
                    || str_starts_with($name, 'order.')
                    || str_starts_with($name, 'coupon.')
                    || str_starts_with($name, 'delivery.')
                    || str_starts_with($name, 'wallet.')
                    || str_starts_with($name, 'auction.'))) {
                $excludedRoutes = [
                    'dashboard.index',
                    'dashboard.notifications',
                    'dashboard.settings',
                    'dashboard.settingsUpdate',
                    'dashboard.profile',
                    'dashboard.logout',
                    'dashboard.locale',
                ];
                if (! in_array($name, $excludedRoutes)) {
                    $routes[] = $name;
                }
            }
        }

        return $routes;
    }

    protected function generatePermissionsFromRoutes(array $routes): array
    {
        $permissions = [];
        foreach ($routes as $routeName) {
            $permissionName = str_replace(['dashboard.', 'product.', 'order.', 'coupon.', 'delivery.', 'wallet.', 'auction.'], '', $routeName);
            $parts = explode('.', $permissionName);
            if (count($parts) >= 2) {
                $resource = $parts[0];
                $action = $parts[1];
                $map = [
                    'index' => 'view',
                    'show' => 'view',
                    'create' => 'create',
                    'store' => 'create',
                    'edit' => 'edit',
                    'update' => 'edit',
                    'destroy' => 'delete',
                    'bulkDestroy' => 'delete',
                ];
                $permissionAction = $map[$action] ?? $action;
                $permissionName = "$resource.$permissionAction";
                if (! in_array($permissionName, $permissions)) {
                    $permissions[] = $permissionName;
                }
            } else {
                if (! in_array($routeName, $permissions)) {
                    $permissions[] = $routeName;
                }
            }
        }

        return $permissions;
    }

    protected function createDefaultRoles(): void
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'dashboard']);
        $adminPermissions = Permission::where('guard_name', 'dashboard')
            ->where('name', 'not like', 'roles.%')
            ->where('name', 'not like', 'admins.%')
            ->get();
        $adminRole->syncPermissions($adminPermissions);

        $moderatorRole = Role::firstOrCreate(['name' => 'moderator', 'guard_name' => 'dashboard']);
        $moderatorPermissions = Permission::where('guard_name', 'dashboard')
            ->where('name', 'like', '%.view')
            ->orWhere('name', 'like', '%.edit')
            ->orWhere('name', 'like', '%.create')
            ->get();
        $moderatorRole->syncPermissions($moderatorPermissions);

        $viewerRole = Role::firstOrCreate(['name' => 'viewer', 'guard_name' => 'dashboard']);
        $viewerPermissions = Permission::where('guard_name', 'dashboard')
            ->where('name', 'like', '%.view')
            ->get();
        $viewerRole->syncPermissions($viewerPermissions);
    }
}
