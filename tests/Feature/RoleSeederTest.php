<?php

use Database\Seeders\RoleSeeder;
use Spatie\Permission\Models\Role;

/**
 * Feature: multi-auth-rbac, Property 1: Seeder Idempotency
 * 
 * For any number of times the RoleSeeder is executed, the system should have
 * exactly one 'admin' role and exactly one 'user' role, with no errors thrown
 * on subsequent executions.
 * 
 * Validates: Requirements 2.3
 */
test('RoleSeeder is idempotent - running multiple times creates exactly one admin and one user role', function () {
    $seeder = new RoleSeeder();
    
    // Run seeder multiple times (property-based: testing with random iteration count)
    $iterations = rand(1, 10);
    
    for ($i = 0; $i < $iterations; $i++) {
        // Should not throw any exception
        $seeder->run();
    }
    
    // Verify exactly one admin role exists
    $adminRoles = Role::where('name', 'admin')->where('guard_name', 'web')->get();
    expect($adminRoles)->toHaveCount(1);
    
    // Verify exactly one user role exists
    $userRoles = Role::where('name', 'user')->where('guard_name', 'web')->get();
    expect($userRoles)->toHaveCount(1);
});

/**
 * Property test with 100 iterations as per design specification
 */
test('RoleSeeder idempotency property holds across 100 random execution counts', function () {
    $seeder = new RoleSeeder();
    
    // Run 100 iterations of the property test
    for ($testRun = 0; $testRun < 100; $testRun++) {
        // Random number of seeder executions (1-5 per test run)
        $executions = rand(1, 5);
        
        for ($i = 0; $i < $executions; $i++) {
            $seeder->run();
        }
        
        // Property: exactly one admin role should exist
        $adminCount = Role::where('name', 'admin')->where('guard_name', 'web')->count();
        expect($adminCount)->toBe(1, "Expected exactly 1 admin role after {$executions} executions in test run {$testRun}");
        
        // Property: exactly one user role should exist
        $userCount = Role::where('name', 'user')->where('guard_name', 'web')->count();
        expect($userCount)->toBe(1, "Expected exactly 1 user role after {$executions} executions in test run {$testRun}");
    }
});
