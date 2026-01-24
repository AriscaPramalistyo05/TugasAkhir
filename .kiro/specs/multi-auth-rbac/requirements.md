# Requirements Document

## Introduction

Sistem otentikasi dua level (Admin & User) dengan pemisahan akses yang ketat menggunakan Spatie Laravel-Permission pada Laravel 12 + Livewire 3. Fitur ini mencakup role-based access control (RBAC), redirect logic berdasarkan role, middleware protection, dan UI access control.

## Glossary

- **System**: Aplikasi Laravel 12 + Livewire 3 yang sedang dikembangkan
- **Admin**: User dengan role admin yang memiliki akses penuh ke area administrasi
- **User**: User dengan role user yang hanya memiliki akses ke area publik/home
- **RBAC**: Role-Based Access Control - sistem kontrol akses berdasarkan role
- **Spatie_Permission**: Package Laravel untuk manajemen roles dan permissions
- **Middleware**: Layer yang memfilter HTTP requests sebelum mencapai controller
- **Seeder**: Class untuk mengisi database dengan data awal

## Requirements

### Requirement 1: Spatie Permission Setup

**User Story:** As a developer, I want to install and configure Spatie Laravel-Permission, so that I can manage roles and permissions in the application.

#### Acceptance Criteria

1. THE System SHALL have Spatie Laravel-Permission package installed and configured
2. WHEN the database migrations are run, THE System SHALL create the necessary permission tables (roles, permissions, model_has_roles, model_has_permissions, role_has_permissions)
3. THE User model SHALL use the HasRoles trait from Spatie Permission

### Requirement 2: Role Seeder

**User Story:** As a developer, I want to have predefined roles seeded in the database, so that users can be assigned appropriate access levels.

#### Acceptance Criteria

1. WHEN RoleSeeder is executed, THE System SHALL create an 'admin' role
2. WHEN RoleSeeder is executed, THE System SHALL create a 'user' role
3. IF a role already exists, THEN THE Seeder SHALL skip creation without error

### Requirement 3: Auto Role Assignment on Registration

**User Story:** As a new user, I want to automatically receive the 'user' role upon registration, so that I have appropriate default access.

#### Acceptance Criteria

1. WHEN a new user completes registration, THE System SHALL automatically assign the 'user' role to that user
2. THE System SHALL ensure the role assignment happens after successful user creation

### Requirement 4: Role-Based Login Redirect

**User Story:** As a user, I want to be redirected to the appropriate dashboard based on my role after login, so that I can access my designated area.

#### Acceptance Criteria

1. WHEN a user with 'admin' role successfully logs in, THE System SHALL redirect to /admin/dashboard
2. WHEN a user with 'user' role successfully logs in, THE System SHALL redirect to /home
3. THE System SHALL check the user's role after successful authentication to determine redirect destination

### Requirement 5: Admin Area Protection

**User Story:** As an administrator, I want the admin area to be protected from unauthorized access, so that only admins can access administrative functions.

#### Acceptance Criteria

1. THE System SHALL protect all routes with prefix /admin/* using middleware
2. WHEN a user with 'user' role attempts to access /admin/*, THE System SHALL redirect to /home
3. WHEN a user with 'user' role is redirected from admin area, THE System SHALL display an error flash message
4. WHEN an unauthenticated user attempts to access /admin/*, THE System SHALL redirect to login page
5. WHEN a user with 'admin' role accesses /admin/*, THE System SHALL allow access

### Requirement 6: Folder Structure Reorganization

**User Story:** As a developer, I want admin-related views organized in a dedicated folder, so that the codebase is well-structured and maintainable.

#### Acceptance Criteria

1. THE System SHALL have a resources/views/admin/ directory
2. THE System SHALL have the admin dashboard view located at resources/views/admin/dashboard.blade.php
3. THE System SHALL have management-related views (roles, permissions, users) located within resources/views/admin/

### Requirement 7: Route Organization

**User Story:** As a developer, I want routes organized with proper grouping and naming conventions, so that the routing is clean and maintainable.

#### Acceptance Criteria

1. THE System SHALL group admin routes using Route::group with prefix 'admin'
2. THE System SHALL apply appropriate middleware to the admin route group
3. THE System SHALL use named routes with 'admin.' prefix for admin routes (e.g., admin.dashboard)
4. THE System SHALL have a route for /home accessible to authenticated users

### Requirement 8: UI Access Control

**User Story:** As a user, I want to see only the menu items I have access to, so that the interface is relevant to my role.

#### Acceptance Criteria

1. WHEN an admin views the navigation, THE System SHALL display management menu items (roles, permissions, users)
2. WHEN a user with 'user' role views the navigation, THE System SHALL hide management menu items
3. THE System SHALL use @role('admin') directive to control menu visibility

### Requirement 9: Middleware Registration (Laravel 12 Style)

**User Story:** As a developer, I want middleware registered using Laravel 12 conventions, so that the application follows modern Laravel practices.

#### Acceptance Criteria

1. THE System SHALL register middleware aliases in bootstrap/app.php using Laravel 12 syntax
2. THE System SHALL have a custom middleware or use Spatie's middleware for role checking
3. THE Middleware SHALL be properly aliased for use in route definitions
