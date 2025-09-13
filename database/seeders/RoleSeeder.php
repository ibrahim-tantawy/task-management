<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::create(['name' => 'Admin']);
        Role::create(['name' => 'User']);

        Permission::create(['name' => 'create tasks']);
        Permission::create(['name' => 'edit any tasks']);
        $role = Role::findByName('Admin');
        $role->givePermissionTo(['create tasks', 'edit any tasks']);
        $role = Role::findByName('User');
        $role->givePermissionTo('create tasks');
    }
}