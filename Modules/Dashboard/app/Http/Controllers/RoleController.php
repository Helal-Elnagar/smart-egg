<?php

namespace Modules\Dashboard\App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\Admin\Models\Admin;
use Modules\Dashboard\App\Http\Requests\Roles\RoleStoreRequest;
use Modules\Dashboard\App\Http\Requests\Roles\RoleUpdateRequest;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    use HasDataTable;

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // Role model doesn't have Searchable trait (Spatie package model)
        // So we handle it manually with the data table component
        if ($request->ajax()) {
            $query = Role::query();

            // Search filter
            $q = $request->get('q');
            if ($q) {
                $query->where('name', 'like', "%$q%");
            }

            // Date filters
            if ($dateFrom = $request->get('date_from')) {
                $query->whereDate('created_at', '>=', $dateFrom);
            }
            if ($dateTo = $request->get('date_to')) {
                $query->whereDate('created_at', '<=', $dateTo);
            }

            // Sorting
            $sortBy = $request->get('sort_by', 'id');
            $sortDir = $request->get('sort_dir', 'desc') === 'asc' ? 'asc' : 'desc';
            $allowedSort = ['id', 'name', 'created_at'];
            if (! in_array($sortBy, $allowedSort, true)) {
                $sortBy = 'id';
            }
            $query->orderBy($sortBy, $sortDir);

            // Pagination
            $perPage = (int) $request->get('per_page', 10);
            $roles = $query->paginate($perPage)->appends($request->query());

            $html = view('dashboard::roles.partials.table', compact('roles'))->render();

            return response()->json(['html' => $html]);
        }

        $roles = Role::orderBy('id', 'desc')
            ->paginate((int) $request->get('per_page', 10))
            ->appends($request->query());

        return view('dashboard::roles.index', compact('roles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $permissions = Permission::where('guard_name', 'dashboard')->pluck('name')->toArray();
        $groupedPermissions = $this->groupPermissions($permissions);

        return view('dashboard::roles.create', compact('groupedPermissions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(RoleStoreRequest $request)
    {
        $data = $request->validated();
        $role = Role::create(['name' => $data['name'], 'guard_name' => 'dashboard']);
        $role->syncPermissions($data['permissions'] ?? []);
        noty()->success('تم إنشاء المجموعه بنجاح');

        return to_route('dashboard.roles.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $role = Role::with('permissions')->findOrFail($id);
        $permissions = Permission::where('guard_name', 'dashboard')->pluck('name')->toArray();
        $rolePermissions = $role->permissions->pluck('name')->toArray();
        $groupedPermissions = $this->groupPermissions($permissions);

        return view('dashboard::roles.edit', compact('role', 'groupedPermissions', 'rolePermissions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(RoleUpdateRequest $request, $id)
    {
        $role = Role::findOrFail($id);
        $data = $request->validated();
        $role->update(['name' => $data['name']]);

        $role->syncPermissions($data['permissions'] ?? []);

        noty()->success('تم تحديث بيانات المجموعه بنجاح');

        return to_route('dashboard.roles.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            $role = Role::find($id);
            if (! $role) {
                return response()->json(['ok' => false, 'message' => 'المجموعه غير موجودة'], 404);
            }
            $hasAdmins = Admin::role($role->name, 'dashboard')->exists();
            if ($hasAdmins) {
                return response()->json(['ok' => false, 'message' => __('This role is linked to an admin and cannot be deleted')], 422);
            }
            $role->syncPermissions([]);
            $role->delete();

            return response()->json(['ok' => true, 'message' => 'تم حذف المجموعه بنجاح']);
        } catch (\Exception $e) {
            return response()->json(['ok' => false, 'message' => 'فشل الحذف'], 500);
        }
    }

    public function bulkDestroy(Request $request)
    {
        $ids = (array) $request->input('ids', []);
        if (empty($ids)) {
            return response()->json(['ok' => false, 'message' => __('No Items Selected')], 400);
        }
        $roles = Role::whereIn('id', $ids)->get();
        foreach ($roles as $role) {
            if (Admin::role($role->name, 'dashboard')->exists()) {
                return response()->json(['ok' => false, 'message' => __('This role is linked to an admin and cannot be deleted')], 422);
            }
        }
        foreach ($roles as $role) {
            $role->syncPermissions([]);
            $role->delete();
        }

        return response()->json(['ok' => true, 'message' => __('Deleted Successfully')]);
    }

    /**
     * Group permissions by resource
     */
    protected function groupPermissions(array $permissions): array
    {
        $grouped = [];

        foreach ($permissions as $permission) {
            // Split permission name by dot (e.g., "users.view" => ["users", "view"])
            $parts = explode('.', $permission);

            if (count($parts) === 2) {
                $resource = $parts[0]; // e.g., "users"
                $action = $parts[1];   // e.g., "view"

                if (! isset($grouped[$resource])) {
                    $grouped[$resource] = [];
                }

                $grouped[$resource][$action] = $permission;
            } else {
                // For permissions without a dot, put them in "other" group
                if (! isset($grouped['other'])) {
                    $grouped['other'] = [];
                }
                $grouped['other'][$permission] = $permission;
            }
        }

        // Sort resources alphabetically
        ksort($grouped);

        return $grouped;
    }
}
