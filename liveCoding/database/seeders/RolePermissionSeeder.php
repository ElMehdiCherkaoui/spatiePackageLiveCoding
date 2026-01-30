<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{

    public function run()
    {
        $admin = Role::create(['name' => 'admin']);
        $user = Role::create(['name' => 'user']);

        $create = Permission::create(['name' => 'create profile']);
        $delete = Permission::create(['name' => 'delete profile']);

        $admin->givePermissionTo([$create, $delete]);
        $user->givePermissionTo($create);
        // $user->givePermissionTo([$create, $delete]);
    }
}