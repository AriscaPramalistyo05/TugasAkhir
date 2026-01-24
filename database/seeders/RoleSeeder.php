<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin role using firstOrCreate for idempotency
        Role::firstOrCreate(
            ['name' => 'admin', 'guard_name' => 'web']
        );

        // Create user role using firstOrCreate for idempotency
        Role::firstOrCreate(
            ['name' => 'user', 'guard_name' => 'web']
        );
    }
}
