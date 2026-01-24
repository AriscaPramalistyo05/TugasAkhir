<?php

namespace Tests\Feature\Admin;

use Tests\TestCase;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RoleManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create roles
        Role::create(['name' => 'admin', 'guard_name' => 'web']);
        Role::create(['name' => 'user', 'guard_name' => 'web']);
    }

    public function test_admin_can_access_role_management_page()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/admin/roles');

        $response->assertStatus(200);
        $response->assertSee('Role & Permission Management');
    }

    public function test_non_admin_cannot_access_role_management_page()
    {
        $user = User::factory()->create();
        $user->assignRole('user');

        $response = $this->actingAs($user)->get('/admin/roles');

        $response->assertRedirect('/');
    }

    public function test_admin_can_view_create_role_page()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get('/admin/roles/create');

        $response->assertStatus(200);
        $response->assertSee('Create Role');
    }

    public function test_admin_can_view_edit_role_page()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $role = Role::create(['name' => 'editor', 'guard_name' => 'web']);

        $response = $this->actingAs($admin)->get("/admin/roles/{$role->id}/edit");

        $response->assertStatus(200);
        $response->assertSee('Edit Role');
        $response->assertSee('editor');
    }

    public function test_role_list_shows_all_roles()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        Role::create(['name' => 'editor', 'guard_name' => 'web']);
        Role::create(['name' => 'moderator', 'guard_name' => 'web']);

        $response = $this->actingAs($admin)->get('/admin/roles');

        $response->assertSee('admin');
        $response->assertSee('user');
        $response->assertSee('editor');
        $response->assertSee('moderator');
    }

    public function test_role_list_shows_user_count()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $user1 = User::factory()->create();
        $user1->assignRole('user');
        
        $user2 = User::factory()->create();
        $user2->assignRole('user');

        $response = $this->actingAs($admin)->get('/admin/roles');

        // Should show count for user role
        $response->assertSee('2 users');
    }

    public function test_search_filters_roles()
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        Role::create(['name' => 'editor', 'guard_name' => 'web']);
        Role::create(['name' => 'moderator', 'guard_name' => 'web']);

        $response = $this->actingAs($admin)->get('/admin/roles?search=editor');

        $response->assertSee('editor');
        $response->assertDontSee('moderator');
    }
}