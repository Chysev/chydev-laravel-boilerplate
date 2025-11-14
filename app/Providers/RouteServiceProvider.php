<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Route::middleware(['api'])
            ->prefix('api/v1/user')
            ->group(base_path('routes/api_user.php'));
        Route::middleware(['api'])
            ->prefix('api/v1/admin')
            ->group(base_path('routes/api_admin.php'));
        Route::middleware([''])
            ->group(base_path('routes/api.php'));
    }
}
