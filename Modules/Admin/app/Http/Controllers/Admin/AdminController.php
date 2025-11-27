<?php

namespace Modules\Admin\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Hash;
use Modules\Admin\App\Http\Requests\Admin\StoreAdmin;
use Modules\Admin\App\Http\Requests\Admin\UpdateAdmin;
use Modules\Admin\Models\Admin;
use Spatie\Permission\Models\Role;

class AdminController extends Controller
{
    use HasDataTable;

    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            Admin::class,
            'admin::admins.partials.table',
            'admins'
        );
    }

    public function create()
    {
        $roles = Role::where('guard_name', 'dashboard')->pluck('name');

        return view('admin::admins.create', compact('roles'));
    }

    public function store(StoreAdmin $request)
    {
        $data = $request->validated();
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;
        $data['password'] = Hash::make($data['password']);
        $admin = Admin::create(Arr::except($data, ['role']));
        $admin->assignRole($data['role']);
        noty()->success('تم إنشاء المدير بنجاح');

        return to_route('dashboard.admins.index');
    }

    public function edit($id)
    {
        $admin = Admin::findOrFail($id);
        $roles = Role::where('guard_name', 'dashboard')->pluck('name');

        return view('admin::admins.edit', compact('admin', 'roles'));
    }

    public function update(UpdateAdmin $request, $id)
    {
        $data = $request->validated();
        $admin = Admin::findOrFail($id);
        if (! empty($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }
        $admin->update(Arr::except($data, ['role']));
        if (isset($data['role'])) {
            $admin->syncRoles([$data['role']]);
        }
        noty()->success('تم تعديل بيانات المدير بنجاح');

        return to_route('dashboard.admins.index');
    }

    public function destroy($id)
    {
        Admin::findOrFail($id)->delete();
        noty()->success('تم حذف المدير بنجاح');

        return to_route('dashboard.admins.index');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);
        Admin::whereIn('id', (array) $ids)->delete();
        noty()->success('تم حذف المديرين المحددين بنجاح');

        return to_route('dashboard.admins.index');
    }
}
