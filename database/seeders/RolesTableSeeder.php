<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('roles')->truncate();
        DB::table('roles')->insert([
            [
                'name' => 'Admin',
                'guard_name' => 'web',
                'description' => 'Administrator role with full access',
                'is_active' => true,
            ],
            [
                'name' => 'Editor',
                'guard_name' => 'web',
                'description' => 'Editor role with limited access',
                'is_active' => true,
            ],
            [
                'name' => 'Viewer',
                'guard_name' => 'web',
                'description' => 'Viewer role with read-only access',
                'is_active' => true,
            ],
        ]);
    }
}
