<?php

namespace Database\Seeders;

use App\Models\Sender;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Role::create(['name' => 'Admin']);
        // Role::create(['name' => 'Sender']);
        Role::create(['name' => 'BusinessSender']);
        // Role::create(['name' => 'Driver']);
        // Role::create(['name' => 'DropPoint']);
        // Role::create(['name' => 'Guest']);
    }
}
