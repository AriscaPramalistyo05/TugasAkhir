# Design Document: Multi-Auth & Spatie RBAC

## Overview

Implementasi sistem otentikasi dua level (Admin & User) dengan pemisahan akses ketat menggunakan Spatie Laravel-Permission pada Laravel 12 + Livewire 3. Sistem ini akan memodifikasi flow autentikasi yang ada (Fortify) untuk mendukung role-based redirect dan menambahkan middleware protection untuk area admin.

## Architecture

```mermaid
flowchart TD
    subgraph Authentication Flow
        A[User Login] --> B{Authentication Success?}
        B -->|No| C[Show Error]
        B -->|Yes| D{Check User Role}
        D -->|admin| E[Redirect to /admin/dashboard]
        D -->|user| F[Redirect to /home]
    end

    subgraph Middleware Protection
        G[Request to /admin/*] --> H{Authenticated?}
        H -->|No| I[Redirect to Login]
        H -->|Yes| J{Has admin role?}
        J -->|No| K[Redirect to /home + Flash Error]
        J -->|Yes| L[Allow Access]
    end

    subgraph Registration Flow
        M[New User Registration] --> N[Create User]
        N --> O[Assign 'user' role]
        O --> P[Redirect to /home]
    end
```

## Components and Interfaces

### 1. Spatie Permission Integration

**File: `app/Models/User.php`**
- Add `HasRoles` trait from Spatie Permission
- No additional methods needed, trait provides all role/permission functionality

### 2. Role Seeder

**File: `database/seeders/RoleSeeder.php`**
```php
interface RoleSeederContract {
    public function run(): void;
}
```
- Creates 'admin' and 'user' roles
- Uses `firstOrCreate` to prevent duplicate creation

### 3. Custom Middleware

**File: `app/Http/Middleware/EnsureUserHasRole.php`**
```php
interface RoleMiddlewareContract {
    public function handle(Request $request, Closure $next, string $role): Response;
}
```
- Checks if authenticated user has required role
- Redirects to /home with flash message if unauthorized

### 4. Authentication Response Handler

**File: `app/Http/Responses/LoginResponse.php`**
```php
interface LoginResponseContract {
    public function toResponse($request): RedirectResponse;
}
```
- Implements `Laravel\Fortify\Contracts\LoginResponse`
- Determines redirect destination based on user role

### 5. Route Structure

**Admin Routes Group:**
```
/admin/dashboard     -> admin.dashboard
/admin/users         -> admin.users.index (future)
/admin/roles         -> admin.roles.index (future)
/admin/permissions   -> admin.permissions.index (future)
```

**User Routes:**
```
/home               -> home
/dashboard          -> (removed or redirected)
```

### 6. View Structure

```
resources/views/
├── admin/
│   ├── dashboard.blade.php (copy dari existing dashboard.blade.php)
│   └── (future management views)
├── home.blade.php (sudah ada)
├── dashboard.blade.php (existing, akan di-redirect ke admin atau home)
└── components/
    └── layouts/
        └── app/
            └── sidebar.blade.php (modified for role-based menu)
```

**Note:** File `dashboard.blade.php` yang sudah ada akan di-copy ke `admin/dashboard.blade.php` untuk admin area.

## Data Models

### Spatie Permission Tables (auto-generated)

```mermaid
erDiagram
    users ||--o{ model_has_roles : has
    roles ||--o{ model_has_roles : assigned_to
    roles ||--o{ role_has_permissions : has
    permissions ||--o{ role_has_permissions : assigned_to
    users ||--o{ model_has_permissions : has
    permissions ||--o{ model_has_permissions : assigned_to

    users {
        bigint id PK
        string name
        string email
        timestamp email_verified_at
        string password
        string remember_token
        timestamps created_at
        timestamps updated_at
    }

    roles {
        bigint id PK
        string name
        string guard_name
        timestamps created_at
        timestamps updated_at
    }

    permissions {
        bigint id PK
        string name
        string guard_name
        timestamps created_at
        timestamps updated_at
    }

    model_has_roles {
        bigint role_id FK
        string model_type
        bigint model_id FK
    }

    model_has_permissions {
        bigint permission_id FK
        string model_type
        bigint model_id FK
    }

    role_has_permissions {
        bigint permission_id FK
        bigint role_id FK
    }
```

### Role Data

| Role Name | Guard | Description |
|-----------|-------|-------------|
| admin | web | Full access to admin area |
| user | web | Standard user access |

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system-essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*


### Property 1: Seeder Idempotency

*For any* number of times the RoleSeeder is executed, the system should have exactly one 'admin' role and exactly one 'user' role, with no errors thrown on subsequent executions.

**Validates: Requirements 2.3**

### Property 2: Auto Role Assignment on Registration

*For any* valid user registration data (name, email, password), when a new user is created through the registration process, that user should have the 'user' role assigned.

**Validates: Requirements 3.1**

### Property 3: Role-Based Login Redirect

*For any* authenticated user, the login redirect destination should be determined by their role:
- If user has 'admin' role → redirect to /admin/dashboard
- If user has 'user' role → redirect to /home

**Validates: Requirements 4.1, 4.2**

### Property 4: Admin Route Access Control - User Role Denied

*For any* route with prefix /admin/* and any authenticated user with only 'user' role, accessing that route should result in a redirect to /home with an error flash message.

**Validates: Requirements 5.2, 5.3**

### Property 5: Admin Route Access Control - Unauthenticated Denied

*For any* route with prefix /admin/* and any unauthenticated request, accessing that route should result in a redirect to the login page.

**Validates: Requirements 5.4**

### Property 6: Admin Route Access Control - Admin Allowed

*For any* route with prefix /admin/* and any authenticated user with 'admin' role, accessing that route should be allowed (HTTP 200 response).

**Validates: Requirements 5.5**

### Property 7: Admin Route Naming Convention

*For any* route registered under the /admin prefix, the route name should start with 'admin.' prefix.

**Validates: Requirements 7.3**

### Property 8: Role-Based Menu Visibility

*For any* authenticated user viewing the navigation:
- If user has 'admin' role → management menu items should be visible
- If user has 'user' role → management menu items should NOT be visible

**Validates: Requirements 8.1, 8.2**

## Error Handling

### Authentication Errors

| Scenario | Error Handling |
|----------|----------------|
| Invalid credentials | Show validation error on login form |
| Unauthorized admin access | Redirect to /home with flash message: "Anda tidak memiliki akses ke halaman admin." |
| Unauthenticated admin access | Redirect to login page |
| Role assignment failure | Log error, throw exception (registration should fail) |

### Middleware Error Responses

```php
// EnsureUserHasRole middleware
if (!$user->hasRole($role)) {
    return redirect()->route('home')
        ->with('error', 'Anda tidak memiliki akses ke halaman admin.');
}
```

## Testing Strategy

### Unit Tests

Unit tests will verify specific examples and edge cases:

1. **User Model Tests**
   - User can be assigned a role
   - User can check if has a role
   - User initials method works correctly

2. **Seeder Tests**
   - RoleSeeder creates admin role
   - RoleSeeder creates user role
   - Running seeder twice doesn't create duplicates

3. **Middleware Tests**
   - Middleware allows admin access
   - Middleware denies user access
   - Middleware redirects unauthenticated users

### Property-Based Tests

Property-based tests will use **Pest PHP** with custom generators to verify universal properties:

**Configuration:**
- Minimum 100 iterations per property test
- Tag format: **Feature: multi-auth-rbac, Property {number}: {property_text}**

**Test Files:**
- `tests/Feature/Auth/RoleBasedAccessTest.php` - Properties 3, 4, 5, 6
- `tests/Feature/Auth/RegistrationRoleTest.php` - Property 2
- `tests/Unit/RoleSeederTest.php` - Property 1
- `tests/Feature/NavigationTest.php` - Property 8

### Integration Tests

1. **Full Registration Flow**
   - Register new user → verify role assigned → verify redirect to /home

2. **Full Login Flow**
   - Login as admin → verify redirect to /admin/dashboard
   - Login as user → verify redirect to /home

3. **Admin Area Protection**
   - Access /admin/dashboard as user → verify redirect with flash
   - Access /admin/dashboard as admin → verify access granted

## Implementation Notes

### Laravel 12 Middleware Registration

```php
// bootstrap/app.php
->withMiddleware(function (Middleware $middleware): void {
    $middleware->alias([
        'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
        'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
        'role_or_permission' => \Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
    ]);
})
```

### Fortify Login Response Override

```php
// app/Providers/FortifyServiceProvider.php
use App\Http\Responses\LoginResponse;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

public function register(): void
{
    $this->app->singleton(LoginResponseContract::class, LoginResponse::class);
}
```

### Commands to Run Manually

After implementation, the following commands must be run:

```bash
# 1. Install Spatie Permission
composer require spatie/laravel-permission

# 2. Publish config and migrations
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"

# 3. Run migrations
php artisan migrate

# 4. Clear cache (important for Spatie)
php artisan optimize:clear

# 5. Run seeder
php artisan db:seed --class=RoleSeeder
```
