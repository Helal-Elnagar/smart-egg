<?php

namespace Modules\Admin\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Admin\Models\Admin;
use Spatie\Permission\Models\Role;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $superAdmin = Admin::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Super Admin',
                'email' => 'admin@admin.com',
                'country_code' => '+966',
                'phone' => '1122334455',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $superAdminRole = Role::firstOrCreate(
            ['name' => 'super-admin', 'guard_name' => 'dashboard']
        );

        if (! $superAdmin->hasRole('super-admin')) {
            $superAdmin->assignRole('super-admin');
            $this->command->info('Super admin role assigned to admin@admin.com');
        }

        $this->createTestAdmins();
    }

    protected function createTestAdmins(): void
    {
        $admin = Admin::firstOrCreate(
            ['email' => 'admin.user@admin.com'],
            [
                'name' => 'Admin User',
                'email' => 'admin.user@admin.com',
                'country_code' => '+966',
                'phone' => '2233445566',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $adminRole = Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'dashboard']
        );
        if (! $admin->hasRole('admin')) {
            $admin->assignRole('admin');
        }

        $moderator = Admin::firstOrCreate(
            ['email' => 'moderator@admin.com'],
            [
                'name' => 'Moderator User',
                'email' => 'moderator@admin.com',
                'country_code' => '+966',
                'phone' => '3344556677',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $moderatorRole = Role::firstOrCreate(
            ['name' => 'moderator', 'guard_name' => 'dashboard']
        );
        if (! $moderator->hasRole('moderator')) {
            $moderator->assignRole('moderator');
        }

        $viewer = Admin::firstOrCreate(
            ['email' => 'viewer@admin.com'],
            [
                'name' => 'Viewer User',
                'email' => 'viewer@admin.com',
                'country_code' => '+966',
                'phone' => '4455667788',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        $viewerRole = Role::firstOrCreate(
            ['name' => 'viewer', 'guard_name' => 'dashboard']
        );
        if (! $viewer->hasRole('viewer')) {
            $viewer->assignRole('viewer');
        }
    }
}
