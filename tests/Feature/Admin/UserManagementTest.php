<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'user', 'guard_name' => 'web']);
    }

    public function test_admin_can_access_user_management_page()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertStatus(200);
        $response->assertSee('User Management');
    }

    public function test_non_admin_cannot_access_user_management_page()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->get('/admin/users');

        $response->assertRedirect('/');
    }

    public function test_admin_can_view_create_user_page()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/admin/users/create');

        $response->assertStatus(200);
        $response->assertSee('Create User');
    }

    public function test_admin_can_view_edit_user_page()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $userToEdit = User::factory()->create();

        $response = $this->actingAs($admin)->get("/admin/users/{$userToEdit->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('Edit User');
        $response->assertSee($userToEdit->name);
    }

    public function test_user_list_shows_all_users()
    {
        $admin = User::factory()->create(['name' => 'Admin User']);
        $admin->assignRole('admin');

        $user1 = User::factory()->create(['name' => 'Test User 1']);
        $user2 = User::factory()->create(['name' => 'Test User 2']);

        $response = $this->actingAs($admin)->get('/admin/users');

        $response->assertSee('Admin User');
        $response->assertSee('Test User 1');
        $response->assertSee('Test User 2');
    }

    public function test_search_filters_users()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        User::factory()->create(['name' => 'John Doe', 'email' => 'john@example.com']);
        User::factory()->create(['name' => 'Jane Smith', 'email' => 'jane@example.com']);

        $response = $this->actingAs($admin)->get('/admin/users?search=John');

        $response->assertSee('John Doe');
        $response->assertDontSee('Jane Smith');
    }

    public function test_role_filter_works()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $adminUser = User::factory()->create(['name' => 'Another Admin']);
        $adminUser->assignRole('admin');

        $regularUser = User::factory()->create(['name' => 'Regular User']);
        $regularUser->assignRole('user');

        $response = $this->actingAs($admin)->get('/admin/users?selectedRole=admin');

        $response->assertSee('Another Admin');
        $response->assertDontSee('Regular User');
    }
}