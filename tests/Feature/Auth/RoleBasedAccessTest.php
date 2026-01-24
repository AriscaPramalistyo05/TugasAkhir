<?php

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Support\Facades\Route;

/**
 * Feature: multi-auth-rbac, Property 3: Role-Based Login Redirect
 * 
 * For any authenticated user, the login redirect destination should be determined by their role:
 * - If user has 'admin' role → redirect to /admin/dashboard
 * - If user has 'user' role → redirect to /
 * 
 * Validates: Requirements 4.1, 4.2
 */

beforeEach(function () {
    $this->seed(RoleSeeder::class);
    
    // Register a test admin route for property tests
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', function () {
            return response('Admin Dashboard', 200);
        })->name('dashboard');
        
        Route::get('/test-route', function () {
            return response('Admin Test Route', 200);
        })->name('test');
    });
    
    // Register home route for redirect testing
    Route::get('/', function () {
        return response('Home Page', 200);
    });
});

/**
 * Property test: Admin role users are redirected to /admin/dashboard
 * 
 * For any user with 'admin' role, login should redirect to /admin/dashboard.
 * Running 100 iterations as per design specification.
 */
test('Property 3: admin role users are redirected to /admin/dashboard after login', function () {
    // Run 100 iterations as per design specification
    for ($i = 0; $i < 100; $i++) {
        // Generate random admin user
        $user = User::factory()->withoutTwoFactor()->create([
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
        ]);
        $user->assignRole('admin');
        
        // Perform login
        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);
        
        // Property: admin users should be redirected to /admin/dashboard
        $response->assertRedirect('/admin/dashboard');
        
        // Cleanup: logout for next iteration
        $this->post(route('logout'));
    }
});

/**
 * Property test: User role users are redirected to /
 * 
 * For any user with 'user' role, login should redirect to /.
 * Running 100 iterations as per design specification.
 */
test('Property 3: user role users are redirected to / after login', function () {
    // Run 100 iterations as per design specification
    for ($i = 0; $i < 100; $i++) {
        // Generate random user with 'user' role
        $user = User::factory()->withoutTwoFactor()->create([
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
        ]);
        $user->assignRole('user');
        
        // Perform login
        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);
        
        // Property: user role users should be redirected to /
        $response->assertRedirect('/');
        
        // Cleanup: logout for next iteration
        $this->post(route('logout'));
    }
});

/**
 * Property test: Role determines redirect regardless of user attributes
 * 
 * For any combination of user attributes (name, email), the redirect
 * destination should be determined solely by the user's role.
 */
test('Property 3: redirect destination is determined by role regardless of user attributes', function () {
    // Run 100 iterations with mixed roles
    for ($i = 0; $i < 100; $i++) {
        // Randomly assign admin or user role
        $isAdmin = fake()->boolean();
        $role = $isAdmin ? 'admin' : 'user';
        $expectedRedirect = $isAdmin ? '/admin/dashboard' : '/';
        
        // Generate user with random attributes
        $user = User::factory()->withoutTwoFactor()->create([
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
        ]);
        $user->assignRole($role);
        
        // Perform login
        $response = $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password',
        ]);
        
        // Property: redirect should match the assigned role
        $response->assertRedirect($expectedRedirect);
        
        // Cleanup: logout for next iteration
        $this->post(route('logout'));
    }
});


/**
 * Feature: multi-auth-rbac, Property 4: Admin Route Access Control - User Role Denied
 * 
 * For any route with prefix /admin/* and any authenticated user with only 'user' role,
 * accessing that route should result in a redirect to / with an error flash message.
 * 
 * Validates: Requirements 5.2, 5.3
 */
test('Property 4: user role is denied access to admin routes and redirected to home with error message', function () {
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
        
        // Randomly select an admin route to test
        $adminRoutes = ['/admin/dashboard', '/admin/test-route'];
        $route = $adminRoutes[array_rand($adminRoutes)];
        
        // Attempt to access admin route
        $response = $this->get($route);
        
        // Property: user should be redirected to / (using URL path)
        $response->assertRedirect('/');
        
        // Property: error flash message should be present
        $response->assertSessionHas('error', 'Anda tidak memiliki akses ke halaman admin.');
        
        // Cleanup for next iteration
        auth()->logout();
    }
});

/**
 * Feature: multi-auth-rbac, Property 5: Admin Route Access Control - Unauthenticated Denied
 * 
 * For any route with prefix /admin/* and any unauthenticated request,
 * accessing that route should result in a redirect to the login page.
 * 
 * Validates: Requirements 5.4
 */
test('Property 5: unauthenticated users are denied access to admin routes and redirected to login', function () {
    // Run 100 iterations as per design specification
    for ($i = 0; $i < 100; $i++) {
        // Ensure no user is authenticated
        auth()->logout();
        
        // Randomly select an admin route to test
        $adminRoutes = ['/admin/dashboard', '/admin/test-route'];
        $route = $adminRoutes[array_rand($adminRoutes)];
        
        // Attempt to access admin route without authentication
        $response = $this->get($route);
        
        // Property: unauthenticated user should be redirected to login
        $response->assertRedirect(route('login'));
    }
});

/**
 * Feature: multi-auth-rbac, Property 6: Admin Route Access Control - Admin Allowed
 * 
 * For any route with prefix /admin/* and any authenticated user with 'admin' role,
 * accessing that route should be allowed (HTTP 200 response).
 * 
 * Validates: Requirements 5.5
 */
test('Property 6: admin role users are allowed access to admin routes', function () {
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
        
        // Randomly select an admin route to test
        $adminRoutes = ['/admin/dashboard', '/admin/test-route'];
        $route = $adminRoutes[array_rand($adminRoutes)];
        
        // Attempt to access admin route
        $response = $this->get($route);
        
        // Property: admin should be allowed access (HTTP 200)
        $response->assertStatus(200);
        
        // Cleanup for next iteration
        auth()->logout();
    }
});

/**
 * Property test: Access control is consistent regardless of user attributes
 * 
 * For any combination of user attributes (name, email), the access control
 * decision should be determined solely by the user's role.
 */
test('Property 4-6: access control is determined by role regardless of user attributes', function () {
    // Run 100 iterations with mixed scenarios
    for ($i = 0; $i < 100; $i++) {
        // Randomly determine the scenario
        $scenario = fake()->randomElement(['admin', 'user', 'unauthenticated']);
        
        $adminRoutes = ['/admin/dashboard', '/admin/test-route'];
        $route = $adminRoutes[array_rand($adminRoutes)];
        
        if ($scenario === 'unauthenticated') {
            auth()->logout();
            $response = $this->get($route);
            
            // Property: unauthenticated should redirect to login
            $response->assertRedirect(route('login'));
        } else {
            // Generate user with random attributes
            $user = User::factory()->withoutTwoFactor()->create([
                'name' => fake()->name(),
                'email' => fake()->unique()->safeEmail(),
            ]);
            $user->assignRole($scenario);
            
            $this->actingAs($user);
            $response = $this->get($route);
            
            if ($scenario === 'admin') {
                // Property: admin should be allowed
                $response->assertStatus(200);
            } else {
                // Property: user should be denied and redirected to /
                $response->assertRedirect('/');
                $response->assertSessionHas('error');
            }
            
            auth()->logout();
        }
    }
});
