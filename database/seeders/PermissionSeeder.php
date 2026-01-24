<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Definisi permissions dengan nama yang mudah dipahami
        $permissions = [
            // User Management Permissions
            [
                'name' => 'users.view',
                'display_name' => 'Lihat Data User',
                'description' => 'Dapat melihat daftar dan detail user',
                'group' => 'User Management'
            ],
            [
                'name' => 'users.create',
                'display_name' => 'Tambah User Baru',
                'description' => 'Dapat menambahkan user baru ke sistem',
                'group' => 'User Management'
            ],
            [
                'name' => 'users.edit',
                'display_name' => 'Edit Data User',
                'description' => 'Dapat mengubah data user yang ada',
                'group' => 'User Management'
            ],
            [
                'name' => 'users.delete',
                'display_name' => 'Hapus User',
                'description' => 'Dapat menghapus user dari sistem',
                'group' => 'User Management'
            ],
            
            // Role Management Permissions
            [
                'name' => 'roles.view',
                'display_name' => 'Lihat Data Role',
                'description' => 'Dapat melihat daftar dan detail role',
                'group' => 'Access Control'
            ],
            [
                'name' => 'roles.create',
                'display_name' => 'Tambah Role Baru',
                'description' => 'Dapat membuat role baru',
                'group' => 'Access Control'
            ],
            [
                'name' => 'roles.edit',
                'display_name' => 'Edit Data Role',
                'description' => 'Dapat mengubah role yang ada',
                'group' => 'Access Control'
            ],
            [
                'name' => 'roles.delete',
                'display_name' => 'Hapus Role',
                'description' => 'Dapat menghapus role',
                'group' => 'Access Control'
            ],
            
            // Permission Management Permissions
            [
                'name' => 'permissions.view',
                'display_name' => 'Lihat Data Permission',
                'description' => 'Dapat melihat daftar permission',
                'group' => 'Access Control'
            ],
            [
                'name' => 'permissions.create',
                'display_name' => 'Tambah Permission Baru',
                'description' => 'Dapat membuat permission baru',
                'group' => 'Access Control'
            ],
            [
                'name' => 'permissions.edit',
                'display_name' => 'Edit Data Permission',
                'description' => 'Dapat mengubah permission yang ada',
                'group' => 'Access Control'
            ],
            [
                'name' => 'permissions.delete',
                'display_name' => 'Hapus Permission',
                'description' => 'Dapat menghapus permission',
                'group' => 'Access Control'
            ],
        ];

        // Create permissions
        foreach ($permissions as $permData) {
            Permission::create([
                'name' => $permData['name'],
                'display_name' => $permData['display_name'],
                'description' => $permData['description'],
                'group' => $permData['group'],
                'guard_name' => 'web',
            ]);
        }

        // Create admin role and assign all permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        // Create user role with limited permissions
        $userRole = Role::firstOrCreate(['name' => 'user']);
        // User role tidak memiliki permission apapun secara default
    }
}
