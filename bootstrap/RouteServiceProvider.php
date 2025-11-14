<?php

use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Route;

class RouteServiceProvider extends ServiceProvider
{
    public function boot()
    {
        $this->routes(function () {
            Route::prefix('api/v1/user')
                ->middleware(['api'])
                ->group(base_path('routes/api_user.php'));
            Route::prefix('api/v1/admin')
                ->middleware(['api'])
                ->group(base_path('routes/api_admin.php'));
            Route::prefix('')
                ->middleware([''])
                ->group(base_path('routes/api.php'));
        });
    }
}
