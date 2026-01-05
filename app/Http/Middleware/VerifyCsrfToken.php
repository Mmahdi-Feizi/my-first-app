<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * مسیرهایی که نیاز به CSRF توکن ندارن
     */
    protected $except = [
        'api/cart',
        'api/cart/*',
    ];
}
