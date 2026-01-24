<?php

use App\Actions\Fortify\CreateNewUser;
use App\Models\User;
use Database\Seeders\RoleSeeder;

/**
 * Feature: multi-auth-rbac, Property 2: Auto Role Assignment on Registration
 * 
 * For any valid user registration data (name, email, password), when a new user
 * is created through the registration process, that user should have the 'user'
 * role assigned.
 * 
 * Validates: Requirements 3.1
 */

beforeEach(function () {
    // Seed roles before each test
    $this->seed(RoleSeeder::class);
});

/**
 * Property test: Auto Role Assignment on Registration
 * 
 * For any valid user registration data, the created user should have 'user' role.
 * Running 100 iterations as per design specification.
 */
test('Property 2: newly registered users are automatically assigned the user role', function () {
    $createNewUser = new CreateNewUser();
    
    // Run 100 iterations as per design specification
    for ($i = 0; $i < 100; $i++) {
        // Generate random valid registration data
        $name = fake()->name();
        $email = fake()->unique()->safeEmail();
        $password = 'Password123!';
        
        $input = [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $password,
        ];
        
        // Create user through the registration action
        $user = $createNewUser->create($input);
        
        // Property: user should have 'user' role assigned
        expect($user->hasRole('user'))
            ->toBeTrue("User '{$name}' (iteration {$i}) should have 'user' role assigned after registration");
        
        // Property: user should exist in database with the role
        $freshUser = User::find($user->id);
        expect($freshUser->hasRole('user'))
            ->toBeTrue("User '{$name}' (iteration {$i}) should have 'user' role persisted in database");
    }
});

/**
 * Additional property test: Role assignment happens for all valid name formats
 */
test('Property 2: role assignment works for various name formats', function () {
    $createNewUser = new CreateNewUser();
    
    // Test with various name formats
    $nameFormats = [
        fn() => fake()->firstName(),                    // Single name
        fn() => fake()->firstName() . ' ' . fake()->lastName(), // Two names
        fn() => fake()->firstName() . ' ' . fake()->firstName() . ' ' . fake()->lastName(), // Three names
        fn() => fake()->lastName() . ', ' . fake()->firstName(), // Last, First format
    ];
    
    for ($i = 0; $i < 100; $i++) {
        $nameGenerator = $nameFormats[array_rand($nameFormats)];
        $name = $nameGenerator();
        $email = fake()->unique()->safeEmail();
        $password = 'Password123!';
        
        $input = [
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'password_confirmation' => $password,
        ];
        
        $user = $createNewUser->create($input);
        
        // Property: regardless of name format, user should have 'user' role
        expect($user->hasRole('user'))
            ->toBeTrue("User with name format '{$name}' should have 'user' role assigned");
    }
});
