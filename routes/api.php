<?php

use Illuminate\Support\Facades\Route;
use App\Utils\Api;

Route::get('/status', function () {
    return Api::success('API is running successfully', [
        'timestamp' => now()->toISOString()
    ]);
});

Route::get('/', function () {
    return Api::success('Laravel API', [
        'version' => '1.0.0',
        'status' => 'running'
    ]);
});
