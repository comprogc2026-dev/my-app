<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\ActivityLogsController;
use App\Http\Controllers\TableManagementController;
use App\Http\Controllers\DashboardController;

/* 
|----------------------------------------------------------
|Routes accessible to all users even guest
|----------------------------------------------------------
*/
// Routes or redirect to welcome page
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Routes or redirect to login page
Route::get('/login', function () {

    // Check if the user is already authenticated
    if(Auth::check()){
        // User is already authenticated, redirect to dashboard
        return redirect()->route('dashboard');
    }

    return view('auth.login');
})->name('login');

// Route to process login
Route::post('/login', [AuthController::class, 'postLogin'])->name('login.post')->middleware('throttle:3,1');


// Routes or redirect to registration page
Route::get('/register', function () {
    return view('guest.register');
})->name('register');

// Route to process registration
Route::post('/register', [AuthController::class, 'postRegister'])->name('register.post');

/* 
|----------------------------------------------------------
|Routes accessible ONLY to authenticated users
|----------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    // Route to process logout
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Routes or redirect to dashboard page
    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware(['isSuperadminOrAdmin'])->prefix('administrator')->group(function () {
        // User Management Controller
        Route::get('/user-management', [UserManagementController::class, 'index'])->name('user-management.index');
        Route::post('/user-management/store-user', [UserManagementController::class, 'store'])->name('user-management.store');
        Route::post('/user-management/update-user', [UserManagementController::class, 'update'])->name('user-management.update');
        Route::post('/user-management/delete-user', [UserManagementController::class, 'delete'])->name('user-management.delete');
        Route::post('/user-management/restore-user', [UserManagementController::class, 'restore'])->name('user-management.restore');
        Route::post('/user-management/reset-user-password', [UserManagementController::class, 'resetPassword'])->name('user-management.reset-password');

        // Export Users
        Route::get('/user-management/export-excel', [UserManagementController::class, 'exportExcel'])->name('users.export.excel');
        Route::get('/user-management/export-pdf', [UserManagementController::class, 'exportPdf'])->name('users.export.pdf');

        // Activity Logs Controller
        Route::get('/activity-logs', [ActivityLogsController::class, 'index'])->name('activity-logs.index');

        // Table Management Controller
        Route::get('/table-management/table-one', [TableManagementController::class, 'tableOneIndex'])->name('table-management-one.index');
        Route::get('/table-management/table-two', [TableManagementController::class, 'tableTwoIndex'])->name('table-management-two.index');
    });
});

