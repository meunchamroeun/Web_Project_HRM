<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\backend\DashboardController;
use App\Http\Controllers\backend\EmployeeController;
use App\Http\Controllers\backend\DepartmentController;
use App\Http\Controllers\backend\PositionController;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Position;

use App\Http\Controllers\LoginController;

// Route Model Binding
Route::model('employee', Employee::class);
Route::model('department', Department::class);
Route::model('position', Position::class);

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [LoginController::class, 'register']);
});
Route::post('/logout', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

Route::controller(DashboardController::class)->group(function () {
    Route::get('/', 'index')->name('dashboard.index');
});

Route::resource('employees', EmployeeController::class);

// Redirect /employee to /employees for convenience
Route::redirect('/employee', '/employees');

Route::resource('departments', DepartmentController::class);

// Redirect /department to /departments for convenience
Route::redirect('/department', '/departments');

Route::resource('positions', PositionController::class);
Route::redirect('/position', '/positions');

