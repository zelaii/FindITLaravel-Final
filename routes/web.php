<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FoundItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;

// Public routes - accessible without authentication
Route::middleware('guest')->group(function () {
    Route::get('/', [AuthController::class, 'showLoginForm'])->name('home');
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [RegisterController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register'])->name('register.post');
});

// Protected routes - require authentication
Route::middleware('auth')->group(function () {

    // Main dashboard - using FoundItemController
    Route::get('/dashboard', [FoundItemController::class, 'dashboard'])->name('dashboard');

    // Other pages
    Route::get('/pickup-guidelines', function () {
        return view('pickup_guidelines');
    })->name('pickup-guidelines');

    // Found item routes
    Route::get('/report-found-item', [FoundItemController::class, 'create'])->name('report-found-item.create');
    Route::post('/report-found-item', [FoundItemController::class, 'store'])->name('report-found-item.store');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // API routes
    Route::get('/api/approved-items', [FoundItemController::class, 'getApprovedItems']);
    Route::get('/api/profile-pic', [ProfileController::class, 'getProfilePic']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Admin routes - require admin access
    Route::prefix('admin')->middleware('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/review', [AdminController::class, 'review'])->name('admin.review');

        Route::post('/approve-item', [AdminController::class, 'approveItem'])->name('admin.approve-item');
        Route::post('/reject-item', [AdminController::class, 'rejectItem'])->name('admin.reject-item');

        Route::delete('/delete-items', [AdminController::class, 'deleteItems'])->name('admin.delete-items');
        Route::post('/delete-multiple-items', [AdminController::class, 'deleteMultipleItems'])->name('admin.delete-multiple-items');

        Route::get('/get-approved-items', [AdminController::class, 'getApprovedItemsForAdmin'])->name('admin.get-approved-items');
        Route::get('/items-for-review', [AdminController::class, 'itemsForReview'])->name('admin.items-for-review');
        Route::get('/items-for-review-list', [AdminController::class, 'getItemsForReview'])->name('admin.items-for-review-list');

        Route::post('/mark-as-claimed', [AdminController::class, 'markAsClaimed'])->name('admin.mark-as-claimed');
        Route::post('/claim-items', [AdminController::class, 'claimItems'])->name('admin.claim-items');

        // User management
        Route::get('/users', [AdminController::class, 'userManagement'])->name('admin.users');
        Route::post('/users/{id}/block', [AdminController::class, 'blockUser'])->name('admin.block-user');
        Route::post('/users/{id}/unblock', [AdminController::class, 'unblockUser'])->name('admin.unblock-user');
    });
});

// Fallback route
Route::fallback(function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});
