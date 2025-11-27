<?php

namespace Modules\Admin\Traits;

use Illuminate\Support\Str;

trait HasDynamicPermissions
{
    public function canAccessRoute(string $routeName): bool
    {
        if ($this->hasRole('super-admin')) {
            return true;
        }
        $permissionName = $this->routeToPermission($routeName);

        return $this->hasPermissionTo($permissionName);
    }

    public function routeToPermission(string $routeName): string
    {
        $routeName = Str::after($routeName, 'dashboard.');
        $parts = explode('.', $routeName);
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

            return "$resource.$permissionAction";
        }

        return $routeName;
    }

    public function canView(string $resource): bool
    {
        try {
            return $this->hasPermissionTo("$resource.view");
        } catch (\Exception $e) {
            return false;
        }
    }

    public function canCreate(string $resource): bool
    {
        try {
            return $this->hasPermissionTo("$resource.create");
        } catch (\Exception $e) {
            return false;
        }
    }

    public function canEdit(string $resource): bool
    {
        try {
            return $this->hasPermissionTo("$resource.edit");
        } catch (\Exception $e) {
            return false;
        }
    }

    public function canDelete(string $resource): bool
    {
        try {
            return $this->hasPermissionTo("$resource.delete");
        } catch (\Exception $e) {
            return false;
        }
    }
}
