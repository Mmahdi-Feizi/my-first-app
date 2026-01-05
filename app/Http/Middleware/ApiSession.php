<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Session\Middleware\StartSession;

class ApiSession extends StartSession
{
    public function handle($request, Closure $next)
    {
        return parent::handle($request, $next);
    }
}
