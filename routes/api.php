<?php

use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\ProductController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\RentalController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes — Rental Alat Outdoor & Camping  |  Versi: v1
|--------------------------------------------------------------------------
|
| Layer akses:
|  PUBLIC  → tanpa token
|  PRIVATE → auth:sanctum (Bearer Token)
|  ADMIN   → auth:sanctum + admin (role = 'admin')
|
*/

Route::prefix('v1')->group(function () {

    // ====================================================================
    // PUBLIC — Auth
    // ====================================================================
    Route::prefix('auth')->name('auth.')->group(function () {
        Route::post('/register', [AuthController::class, 'register'])->name('register');
        Route::post('/login', [AuthController::class, 'login'])->name('login');
    });

    // ====================================================================
    // PUBLIC — Katalog (read-only)
    // ====================================================================
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/{category:slug}', [CategoryController::class, 'show'])->name('categories.show');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/{product:slug}/availability', [ProductController::class, 'checkAvailability'])->name('products.availability');
    Route::get('/products/{product:slug}', [ProductController::class, 'show'])->name('products.show');

    // ====================================================================
    // PRIVATE — auth:sanctum
    // ====================================================================
    Route::middleware('auth:sanctum')->group(function () {

        // Auth
        Route::prefix('auth')->name('auth.')->group(function () {
            Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
            Route::get('/me', [AuthController::class, 'me'])->name('me');
        });

        // Profile & Pengaturan Akun
        Route::prefix('profile')->name('profile.')->group(function () {
            Route::get('/', [ProfileController::class, 'show'])->name('show');
            Route::put('/', [ProfileController::class, 'update'])->name('update');
            Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password');
            Route::post('/avatar', [ProfileController::class, 'uploadAvatar'])->name('avatar');
        });

        // Customer Rentals
        Route::apiResource('rentals', RentalController::class)
            ->only(['index', 'store', 'show']);
        Route::post('rentals/{rental}/cancel', [RentalController::class, 'cancel'])
            ->name('rentals.cancel');
        Route::post('rentals/{rental}/pay-qris', [RentalController::class, 'payQris'])
            ->name('rentals.pay-qris');
        Route::post('rentals/{rental}/confirm-qris', [RentalController::class, 'confirmQris'])
            ->name('rentals.confirm-qris');

        // ================================================================
        // ADMIN — auth:sanctum + admin (role = 'admin')
        // ================================================================
        Route::prefix('admin')->name('admin.')->middleware('admin')->group(function () {

            // ── Dashboard Admin ──────────────────────────────────────────
            Route::get('/dashboard', [DashboardController::class, 'index'])
                ->name('dashboard');

            // ── Rental Management ────────────────────────────────────────
            Route::prefix('rentals')->name('rentals.')->group(function () {
                Route::get('/', [App\Http\Controllers\Api\Admin\RentalController::class, 'index'])->name('index');
                Route::get('/{rental}', [App\Http\Controllers\Api\Admin\RentalController::class, 'show'])->name('show');
                Route::put('/{rental}/status', [App\Http\Controllers\Api\Admin\RentalController::class, 'updateStatus'])->name('update-status');
            });

            // ── Category CRUD ────────────────────────────────────────────
            Route::apiResource('categories', App\Http\Controllers\Api\Admin\CategoryController::class)
                ->except(['index', 'show']);

            // ── Product CRUD ─────────────────────────────────────────────
            Route::apiResource('products', App\Http\Controllers\Api\Admin\ProductController::class)
                ->except(['index', 'show']);
            Route::post('/products/{product}/image', [App\Http\Controllers\Api\Admin\ProductController::class, 'uploadImage'])
                ->name('products.upload-image');

        }); // end admin

    }); // end auth:sanctum

}); // end v1
