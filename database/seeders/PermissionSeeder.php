<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            'dashboard',
            'Role list',
            'Role Create',
            'Role Edit',
            'Users List',
            'User Profile',
            'Users',
            'Roles',
            'Permissions',
            'Permission List',
            'Permission Create',
            'Permission Edit',
            'Permission Delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $role = Role::firstOrCreate(['name' => 'Superadmin']);
        $role->syncPermissions(Permission::all());

        $user = User::find(1); // your Superadmin
        $user->assignRole($role);
    }

}
