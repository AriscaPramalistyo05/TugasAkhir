<?php

use Illuminate\Support\Facades\Route;

/**
 * Feature: multi-auth-rbac, Property 7: Admin Route Naming Convention
 * 
 * For any route registered under the /admin prefix, the route name should start with 'admin.' prefix.
 * 
 * Validates: Requirements 7.3
 */

/**
 * Property test: All admin routes have 'admin.' prefix in their names
 * 
 * For any route with URI starting with 'admin/', the route name should start with 'admin.'
 * Running 100 iterations to verify the property holds consistently.
 */
test('Property 7: all routes under /admin prefix have route names starting with admin.', function () {
    // Get all registered routes
    $routes = Route::getRoutes();
    
    // Collect all admin routes (routes with URI starting with 'admin' or 'admin/')
    $adminRoutes = collect($routes->getRoutes())->filter(function ($route) {
        $uri = $route->uri();
        return $uri === 'admin' || str_starts_with($uri, 'admin/');
    });
    
    // Property: there should be at least one admin route registered
    expect($adminRoutes->count())->toBeGreaterThan(0, 'Expected at least one admin route to be registered');
    
    // Run 100 iterations to verify the property holds
    for ($i = 0; $i < 100; $i++) {
        // For each iteration, verify all admin routes follow the naming convention
        foreach ($adminRoutes as $route) {
            $routeName = $route->getName();
            $routeUri = $route->uri();
            
            // Property: route name should not be null
            expect($routeName)->not->toBeNull(
                "Admin route '{$routeUri}' should have a name, but it is null"
            );
            
            // Property: route name should start with 'admin.'
            expect(str_starts_with($routeName, 'admin.'))->toBeTrue(
                "Admin route '{$routeUri}' should have name starting with 'admin.', but got '{$routeName}'"
            );
        }
    }
});

/**
 * Property test: Admin route naming is consistent across route collection
 * 
 * For any randomly selected admin route, the naming convention should hold.
 */
test('Property 7: randomly selected admin routes follow naming convention', function () {
    // Get all registered routes
    $routes = Route::getRoutes();
    
    // Collect all admin routes
    $adminRoutes = collect($routes->getRoutes())->filter(function ($route) {
        $uri = $route->uri();
        return $uri === 'admin' || str_starts_with($uri, 'admin/');
    })->values();
    
    // Property: there should be at least one admin route
    expect($adminRoutes->count())->toBeGreaterThan(0, 'Expected at least one admin route to be registered');
    
    // Run 100 iterations with random route selection
    for ($i = 0; $i < 100; $i++) {
        // Randomly select an admin route
        $randomIndex = rand(0, $adminRoutes->count() - 1);
        $route = $adminRoutes[$randomIndex];
        
        $routeName = $route->getName();
        $routeUri = $route->uri();
        
        // Property: route name should exist
        expect($routeName)->not->toBeNull(
            "Iteration {$i}: Admin route '{$routeUri}' should have a name"
        );
        
        // Property: route name should start with 'admin.'
        expect(str_starts_with($routeName, 'admin.'))->toBeTrue(
            "Iteration {$i}: Admin route '{$routeUri}' should have name starting with 'admin.', but got '{$routeName}'"
        );
    }
});

/**
 * Property test: No admin route violates the naming convention
 * 
 * For all admin routes, none should have a name that doesn't start with 'admin.'
 */
test('Property 7: no admin route violates the naming convention', function () {
    // Get all registered routes
    $routes = Route::getRoutes();
    
    // Collect all admin routes
    $adminRoutes = collect($routes->getRoutes())->filter(function ($route) {
        $uri = $route->uri();
        return $uri === 'admin' || str_starts_with($uri, 'admin/');
    });
    
    // Property: there should be at least one admin route
    expect($adminRoutes->count())->toBeGreaterThan(0, 'Expected at least one admin route to be registered');
    
    // Run 100 iterations to verify no violations
    for ($i = 0; $i < 100; $i++) {
        // Find any route that violates the naming convention
        $violations = $adminRoutes->filter(function ($route) {
            $routeName = $route->getName();
            // A violation is either: no name, or name doesn't start with 'admin.'
            return $routeName === null || !str_starts_with($routeName, 'admin.');
        });
        
        // Property: there should be no violations
        if ($violations->count() > 0) {
            $violationDetails = $violations->map(function ($route) {
                return "URI: {$route->uri()}, Name: " . ($route->getName() ?? 'null');
            })->implode('; ');
            $this->fail("Found admin routes violating naming convention: {$violationDetails}");
        }
        expect($violations->count())->toBe(0);
    }
});
