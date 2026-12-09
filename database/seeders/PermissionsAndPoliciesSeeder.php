<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use App\Policies\OrderPolicy;
use Illuminate\Support\Facades\Gate;
use Spatie\Permission\Models\Role;

class PermissionsAndPoliciesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Permission::create(['name' => 'create-order']);
        Permission::create(['name' => 'view-order']);
        Permission::create(['name' => 'edit-order']);
        Permission::create(['name' => 'create-settings']);


        Role::findByName('Admin')->givePermissionTo(['create-order', 'view-order', 'edit-order', 'edit-order', 'create-settings']);
        Role::findByName('Driver')->givePermissionTo('view-order', 'edit-order', 'create-settings');
        Role::findByName('Sender')->givePermissionTo('create-order', 'edit-order');
    }
}
