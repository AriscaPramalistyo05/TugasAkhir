# Implementation Plan: Multi-Auth & Spatie RBAC

## Overview

Implementasi sistem Multi-Auth dengan Spatie Laravel-Permission pada Laravel 12 + Livewire 3. Tasks disusun secara incremental, dimulai dari setup package hingga UI access control.

## Tasks

- [x] 1. Setup Spatie Laravel-Permission
  - [x] 1.1 Update User model dengan HasRoles trait
    - Tambahkan `use Spatie\Permission\Traits\HasRoles;` di User model
    - Tambahkan trait `HasRoles` ke class
    - _Requirements: 1.3_

  - [x] 1.2 Buat RoleSeeder untuk roles admin dan user
    - Buat file `database/seeders/RoleSeeder.php`
    - Gunakan `firstOrCreate` untuk idempotency
    - _Requirements: 2.1, 2.2, 2.3_

  - [x] 1.3 Write property test untuk Seeder Idempotency

    - **Property 1: Seeder Idempotency**
    - **Validates: Requirements 2.3**

- [x] 2. Implement Auto Role Assignment on Registration
  - [x] 2.1 Modifikasi CreateNewUser action
    - Update `app/Actions/Fortify/CreateNewUser.php`
    - Assign role 'user' setelah user dibuat
    - _Requirements: 3.1, 3.2_

  - [x] 2.2 Write property test untuk Auto Role Assignment

    - **Property 2: Auto Role Assignment on Registration**
    - **Validates: Requirements 3.1**

- [x] 3. Implement Role-Based Login Redirect
  - [x] 3.1 Buat LoginResponse class
    - Buat file `app/Http/Responses/LoginResponse.php`
    - Implement `Laravel\Fortify\Contracts\LoginResponse`
    - Check role dan redirect sesuai: admin → /admin/dashboard, user → /home
    - _Requirements: 4.1, 4.2, 4.3_

  - [x] 3.2 Register LoginResponse di FortifyServiceProvider
    - Bind `LoginResponse` ke `LoginResponseContract` di method `register()`
    - _Requirements: 4.1, 4.2_

  - [x] 3.3 Write property test untuk Role-Based Login Redirect

    - **Property 3: Role-Based Login Redirect**
    - **Validates: Requirements 4.1, 4.2**

- [x] 4. Setup Middleware dan Route Protection
  - [x] 4.1 Register Spatie middleware aliases di bootstrap/app.php
    - Tambahkan alias untuk 'role', 'permission', 'role_or_permission'
    - Gunakan sintaks Laravel 12
    - _Requirements: 9.1, 9.2, 9.3_

  - [x] 4.2 Buat custom EnsureUserIsAdmin middleware
    - Buat file `app/Http/Middleware/EnsureUserIsAdmin.php`
    - Redirect ke /home dengan flash message jika bukan admin
    - _Requirements: 5.2, 5.3_

  - [x] 4.3 Register custom middleware di bootstrap/app.php
    - Tambahkan alias 'admin' untuk EnsureUserIsAdmin
    - _Requirements: 9.1_

  - [x] 4.4 Write property tests untuk Admin Route Access Control

    - **Property 4: Admin Route Access Control - User Role Denied**
    - **Property 5: Admin Route Access Control - Unauthenticated Denied**
    - **Property 6: Admin Route Access Control - Admin Allowed**
    - **Validates: Requirements 5.2, 5.3, 5.4, 5.5**

- [x] 5. Setup Routes dan Views
  - [x] 5.1 Buat folder admin dan copy dashboard view
    - Buat direktori `resources/views/admin/`
    - Copy `dashboard.blade.php` ke `resources/views/admin/dashboard.blade.php`
    - Update route reference di admin dashboard jika perlu
    - _Requirements: 6.1, 6.2_

  - [x] 5.2 Update routes/web.php dengan admin route group
    - Buat Route::group dengan prefix 'admin' dan middleware ['auth', 'admin']
    - Tambahkan route admin.dashboard
    - Pastikan route /home tersedia
    - Update route dashboard lama untuk redirect berdasarkan role
    - _Requirements: 7.1, 7.2, 7.3, 7.4_

  - [x] 5.3 Write property test untuk Admin Route Naming Convention

    - **Property 7: Admin Route Naming Convention**
    - **Validates: Requirements 7.3**

- [x] 6. Implement UI Access Control
  - [x] 6.1 Update sidebar navigation dengan @role directive
    - Modifikasi `resources/views/components/layouts/app/sidebar.blade.php`
    - Tambahkan menu Management yang hanya visible untuk admin
    - Gunakan `@role('admin')` directive
    - _Requirements: 8.1, 8.2, 8.3_

  - [x] 6.2 Write property test untuk Role-Based Menu Visibility

    - **Property 8: Role-Based Menu Visibility**
    - **Validates: Requirements 8.1, 8.2**

- [x] 7. Checkpoint - Ensure all tests pass
  - Jalankan `php artisan test`
  - Ensure all tests pass, ask the user if questions arise.

- [x] 8. Update DatabaseSeeder
  - [x] 8.1 Tambahkan RoleSeeder ke DatabaseSeeder
    - Update `database/seeders/DatabaseSeeder.php`
    - Call RoleSeeder
    - _Requirements: 2.1, 2.2_

- [ ] 9. Final Checkpoint
  - Ensure all tests pass, ask the user if questions arise.
  - Provide list of manual commands to run

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Sebelum menjalankan tasks, user harus menjalankan:
  ```bash
  composer require spatie/laravel-permission
  php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"
  php artisan migrate
  php artisan optimize:clear
  ```
- Setelah semua tasks selesai, jalankan:
  ```bash
  php artisan db:seed --class=RoleSeeder
  ```
- Each task references specific requirements for traceability
- Property tests validate universal correctness properties
