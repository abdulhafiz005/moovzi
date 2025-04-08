<?php

namespace Database\Seeders;

use App\Models\RolePermissions;
use App\Models\UserRoles;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        UserRoles::create([
            'role_name' => 'vendor_user',
            'role_status' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
