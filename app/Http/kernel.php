<?php

namespace App\Http ;

use Illuminate\Foundation\Http\Kernel as HttpKernel ;
use App\Http\Middleware\InitializeTenant;
use App\Http\Middleware\Authenticate;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;
class Kernel extends HttpKernel
{
    Protected $routeMiddleware = [
        'tenant.initialize' => \App\Http\Middleware\InitializeTenant ::class,
        'role'=>\Spatie\Permission\Middleware\RoleMiddleware::class,
        'permission'=>\Spatie\Permission\Middleware\PermissionMiddleware::class,
        'role_or_permission'=>\Spatie\Permission\Middleware\RoleOrPermissionMiddleware::class,
        'auth'=>\App\Http\Middleware\Authenticate ::class,
    ] ;
}


