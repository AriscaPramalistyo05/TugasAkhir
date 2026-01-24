<?php

use App\Models\User;
use Database\Seeders\RoleSeeder;

/**
 * Feature: multi-auth-rbac, Property 8: Role-Based Menu Visibility
 * 
 * For any authenticated user viewing the navigation:
 * - If user has 'admin' role → management menu items should be visible
 * - If user has 'user' role → management menu items should NOT be visible
 * 
 * Validates: Requirements 8.1, 8.2
 */

beforeEach(function () {
    $this->seed(RoleSeeder::class);
});

/**
 * Property test: Admin users can see management menu items
 * 
 * For any user with 'admin' role, the navigation should display management menu items.
 * Running 100 iterations as per design specification.
 */
test('Property 8: admin role users can see management menu items in navigation', function () {
    // Run 100 iterations as per design specification
    for ($i = 0; $i < 100; $i++) {
        // Generate random admin user
        $user = User::factory()->withoutTwoFactor()->create([
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
        ]);
        $user->assignRole('admin');
        
        // Authenticate as admin
        $this->actingAs($user);
        
        // Access admin dashboard which uses the sidebar layout
        $response = $this->get(route('admin.dashboard'));
        
        // Property: admin should see the Management section
        $response->assertSee('Management');
        $response->assertSee('Admin Dashboard');
        
        // Cleanup for next iteration
        auth()->logout();
    }
});

/**
 * Property test: User role users cannot see management menu items
 * 
 * For any user with 'user' role, the navigation should NOT display management menu items.
 * Running 100 iterations as per design specification.
 */
test('Property 8: user role users cannot see management menu items in navigation', function () {
    // Run 100 iterations as per design specification
    for ($i = 0; $i < 100; $i++) {
        // Generate random user with 'user' role
        $user = User::factory()->withoutTwoFactor()->create([
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
        ]);
        $user->assignRole('user');
        
        // Authenticate as user
        $this->actingAs($user);
        
        // Access profile settings page which uses the sidebar layout
        $response = $this->get(route('profile.edit'));
        
        // Property: user should NOT see the Management section
        $response->assertDontSee('Management');
        $response->assertDontSee('Admin Dashboard');
        
        // Cleanup for next iteration
        auth()->logout();
    }
});

/**
 * Property test: Menu visibility is determined by role regardless of user attributes
 * 
 * For any combination of user attributes (name, email), the menu visibility
 * should be determined solely by the user's role.
 */
test('Property 8: menu visibility is determined by role regardless of user attributes', function () {
    // Run 100 iterations with mixed roles
    for ($i = 0; $i < 100; $i++) {
        // Randomly assign admin or user role
        $isAdmin = fake()->boolean();
        $role = $isAdmin ? 'admin' : 'user';
        
        // Generate user with random attributes
        $user = User::factory()->withoutTwoFactor()->create([
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
        ]);
        $user->assignRole($role);
        
        // Authenticate as user
        $this->actingAs($user);
        
        // Access profile settings page which uses the sidebar layout and is accessible to all authenticated users
        $response = $this->get(route('profile.edit'));
        
        if ($isAdmin) {
            // Property: admin should see management menu
            $response->assertSee('Management');
            $response->assertSee('Admin Dashboard');
        } else {
            // Property: user should NOT see management menu
            $response->assertDontSee('Management');
            $response->assertDontSee('Admin Dashboard');
        }
        
        // Cleanup for next iteration
        auth()->logout();
    }
});
