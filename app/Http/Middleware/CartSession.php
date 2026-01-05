<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;

class CartSession
{
    public function handle($request, Closure $next)
    {
        // فعال کردن سشن فقط برای این روت‌ها
        if (!Session::isStarted()) {
            Session::start();
        }

        return $next($request);
    }
}
