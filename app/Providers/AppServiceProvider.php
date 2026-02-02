<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Define custom route model bindings for models with custom primary keys
        Route::bind('position', function ($value) {
            return \App\Models\Position::where('position_id', $value)->firstOrFail();
        });
        
        Route::bind('department', function ($value) {
            return \App\Models\Department::where('department_id', $value)->firstOrFail();
        });
        
        Route::bind('employee', function ($value) {
            return \App\Models\Employee::where('employee_id', $value)->firstOrFail();
        });
    }
}