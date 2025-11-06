<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\SettingCtr;

use App\Http\Controllers\TenantAuthController;
use App\Http\Controllers\HomeCtr;

Route::get('/', [HomeCtr::class, 'index'])->name('index');
Route::get('/contact', [HomeCtr::class, 'contact'])->name('contact');
Route::get('/about', [HomeCtr::class, 'about'])->name('about');

Route::prefix('admin')->group(function () {
    Route::get('/login', [AdminController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AdminController::class, 'login']);

    // Route::middleware(['auth:admin'])->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/logout', [AdminController::class, 'logout'])->name('logout');

        Route::get('/category', [CategoryCtr::class, 'index'])->name('category');
        Route::get('/add-category', [CategoryCtr::class, 'add'])->name('addCategory');
        Route::post('/add-category', [CategoryCtr::class, 'insert'])->name('insertCategory');
        Route::get('/edit-category/{id}', [CategoryCtr::class, 'edit'])->name('editCategory');
        Route::post('/update-category/{id}', [CategoryCtr::class, 'update'])->name('updateCategory');
        Route::post('/category-delete/{id}', [CategoryCtr::class, 'delete']);
        Route::post('/category-change-status', [CategoryCtr::class, 'changeStatus']);   

        Route::get('/change-pass', [SettingCtr::class, 'index'])->name('changePassword');
        Route::post('/update-pass', [SettingCtr::class, 'updatePassword'])->name('updatePassword');
        
    });
// });

Route::middleware(['web', 'tenant'])->group(function () {
    Route::get('/login', [TenantAuthController::class, 'showLoginForm'])->name('tenant.login');
    Route::post('/login', [TenantAuthController::class, 'login'])->name('tenant.login.submit');

    Route::middleware(['auth'])->group(function () {
        Route::get('/dashboard', [TenantAuthController::class, 'dashboard'])->name('tenant.dashboard');
        Route::get('/logout', [TenantAuthController::class, 'logout'])->name('tenant.logout');
    });
});

// Route::get('/', function () {
//     return view('welcome');
// });

