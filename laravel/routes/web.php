<?php

use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MarketingController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VaultRecordController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect('index.html'));

Route::get('index.html', [MarketingController::class, 'index']);
Route::get('about.html', [MarketingController::class, 'about']);
Route::get('services.html', [MarketingController::class, 'services']);
Route::get('features.html', [MarketingController::class, 'features']);
Route::get('contact.html', [MarketingController::class, 'contact']);
Route::post('contact.html', [ContactController::class, 'store'])->name('contact.send');

Route::middleware('guest')->group(function () {
    Route::get('login.html', [AuthenticatedSessionController::class, 'create']);
    Route::get('register.html', [RegisteredUserController::class, 'create']);
});

Route::middleware('auth')->group(function () {
    Route::get('dashboard.html', DashboardController::class)->name('panel.dashboard');
    Route::get('/dashboard', fn () => redirect('dashboard.html'))->name('dashboard');

    Route::get('data-management.html', [VaultRecordController::class, 'index'])->name('vault.index');
    Route::post('vault/bulk-upload', [VaultRecordController::class, 'bulkUpload'])->name('vault.bulk-upload');
    Route::resource('vault-records', VaultRecordController::class)->only(['store', 'update', 'destroy']);

    Route::get('profile.html', [ProfileController::class, 'show'])->name('profile.page');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::middleware('can:manage-users')->group(function () {
        Route::get('users.html', [UserController::class, 'index'])->name('admin.users.index');
        Route::resource('users', UserController::class)->except(['index'])->names('admin.users');
    });

    Route::middleware('can:view-analytics')->group(function () {
        Route::get('analytics.html', AnalyticsController::class)->name('analytics.index');
        Route::get('analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');
    });
});

require __DIR__.'/auth.php';
