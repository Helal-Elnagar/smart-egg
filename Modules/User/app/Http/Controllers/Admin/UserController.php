<?php

namespace Modules\User\App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Traits\HasDataTable;
use Illuminate\Http\Request;
use Modules\User\App\Http\Requests\Users\UserStoreRequest;
use Modules\User\App\Http\Requests\Users\UserUpdateRequest;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    use HasDataTable;

    /**
     * Users index page
     */
    public function index(Request $request)
    {
        return $this->handleDataTableRequest(
            $request,
            User::class,
            'user::users.partials.table',
            'users',
            [], // No eager loading needed
            function ($query) {
                return $query->client(); // Apply client scope
            }
        );
    }

    /**
     * Show create user form
     */
    public function create()
    {
        $roles = Role::all();

        return view('user::users.create', compact('roles'));
    }

    /**
     * Show edit user form
     */
    public function edit($id)
    {
        $user = User::client()->findOrFail($id);

        return view('user::users.edit', compact('user'));
    }

    /**
     * Store a new user
     */
    public function store(UserStoreRequest $request)
    {
        $data = $request->validated();
        $data['is_active'] = isset($data['is_active']) ? (bool) $data['is_active'] : true;
        // Always set type to 'client' for users module
        $data['type'] = 'client';
        User::create($data);
        noty()->success('تم إنشاء المستخدم بنجاح');

        return to_route('dashboard.users.index');
    }

    /**
     * Update an existing user
     */
    public function update(UserUpdateRequest $request, $id)
    {
        $user = User::client()->findOrFail($id);
        $data = $request->validated();
        $data['type'] = 'client'; // Ensure type remains client
        if (empty($data['password'])) {
            unset($data['password']);
        }
        if (isset($data['is_active'])) {
            $data['is_active'] = (bool) $data['is_active'];
        }
        $user->update($data);
        noty()->success('تم تحديث بيانات المستخدم بنجاح');

        return to_route('dashboard.users.index');
    }

    /**
     * Delete single user (AJAX)
     */
    public function destroy($id)
    {
        return $this->handleDelete($id, User::class);
    }

    /**
     * Bulk delete users (AJAX)
     */
    public function bulkDestroy(Request $request)
    {
        return $this->handleBulkDelete($request, User::class);
    }
}
