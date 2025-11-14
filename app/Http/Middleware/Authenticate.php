<?php

namespace App\Http\Middleware;

use Closure;
use App\Utils\Api;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{

    public function handle($request, Closure $next, ...$guards)
    {
        if (!empty($guards)) {
            foreach ($guards as $guard) {
                if (Auth::guard($guard)->check()) {
                    return $next($request);
                }
            }
            return Api::error("Unauthorized. You do not have access to this api.");
        }

        if (!Auth::guard('admin')->check() && !Auth::guard('api')->check()) {
            return Api::error("Unauthorized. You do not have access to this api.");
        }

        return $next($request);
    }
}
