<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

// Manager Routes
Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/manager/dashboard', function () {
        return view('manager.dashboard');
    })->name('manager.dashboard');
});

Route::get('/debug-roles', function () {
    $user = \App\Models\User::where('email', 'admin@example.com')->first();
    return [
        'has_role_admin' => $user->hasRole('admin'),
        'has_any_role_admin' => $user->hasAnyRole(['admin']),
        'roles' => $user->roles->pluck('name'),
        'session_driver' => config('session.driver'),
        'cache_driver' => config('cache.default'),
        'db_role' => $user->role,
    ];
});

require __DIR__.'/auth.php';
