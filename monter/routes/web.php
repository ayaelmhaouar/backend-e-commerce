<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AdminDashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Route::get('/register', [UserController::class, 'showRegisterForm']);
// Route::post('/register', [UserController::class, 'register']);

// Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
// Route::post('/login', [UserController::class, 'login']);

Route::get('/home', function () {
    return view('home');
})->middleware('auth');

// Route::post('/logout', [UserController::class, 'logout']);

// admin

Route::prefix('admin')->name('admin.')->group(function () {

    // LOGIN
    Route::get('login', [AdminController::class, 'create'])
        ->name('login');

    Route::post('login', [AdminController::class, 'store'])
        ->name('login.request');

   
    Route::middleware('auth:admin')->group(function () {

        // DASHBOARD
        Route::get('dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');

        // EDIT
        Route::get('edit/{id}', [AdminController::class, 'edit'])
            ->name('edit');

            
             Route::post('edit', [AdminController::class, 'verifyPassword'])
            ->name('verifyPassword');
           
        // LOGOUT
        Route::get('admin/logout', [AdminController::class, 'destroy'])
            ->name('admin.logout');
    });
});
