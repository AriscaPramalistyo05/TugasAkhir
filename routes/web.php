<?php

use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    $services = \App\Models\Service::where('is_active', true)->orderBy('order')->get();
    return view('home', compact('services'));
})->name('home');

Route::get('/product', function () {
    return view('product');
})->name('product');

Route::get('/product/{id}', function ($id) {
    // In a real application, you would fetch the product from database
    // For now, we'll just pass the ID to the view
    return view('detail-product', compact('id'));
})->name('product.detail');

Route::get('/cart', function () {
    return view('cart');
})->name('cart');

Route::get('/checkout', function () {
    return view('checkout');
})->name('checkout');

// Dashboard route - redirect based on role
Route::get('dashboard', function () {
    if (auth()->user()->hasRole('admin')) {
        return redirect()->route('admin.dashboard');
    }
    return redirect('/');
})->middleware(['auth', 'verified'])->name('dashboard');

// Admin routes group with prefix 'admin' and middleware ['auth', 'admin']
Route::prefix('admin')->middleware(['auth', 'admin'])->name('admin.')->group(function () {
    Route::view('dashboard', 'admin.dashboard')->name('dashboard');
    
    // User Management Routes
    Route::get('users', \App\Livewire\Admin\Users\Index::class)->name('users.index');
    Route::get('users/create', \App\Livewire\Admin\Users\Create::class)->name('users.create');
    Route::get('users/{user}/edit', \App\Livewire\Admin\Users\Edit::class)->name('users.edit');
    
    // Role Management Routes
    Route::get('roles', \App\Livewire\Admin\Roles\Index::class)->name('roles.index');
    Route::get('roles/create', \App\Livewire\Admin\Roles\Create::class)->name('roles.create');
    Route::get('roles/{role}/edit', \App\Livewire\Admin\Roles\Edit::class)->name('roles.edit');
    
    // Permission Management Routes
    Route::get('permissions', \App\Livewire\Admin\Permissions\Index::class)->name('permissions.index');
    Route::get('permissions/create', \App\Livewire\Admin\Permissions\Create::class)->name('permissions.create');
    Route::get('permissions/{permission}/edit', \App\Livewire\Admin\Permissions\Edit::class)->name('permissions.edit');
    
    // Service Management Routes
    Route::get('services', \App\Livewire\Admin\Services\Index::class)->name('services.index');
    Route::get('services/create', \App\Livewire\Admin\Services\Create::class)->name('services.create');
    Route::get('services/{service}/edit', \App\Livewire\Admin\Services\Edit::class)->name('services.edit');
});

Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
