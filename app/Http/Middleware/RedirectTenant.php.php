<?php

namespace App\Http\Middleware ;

use Closure ;
use Illuminate\Http\Request ;

class RedirectTenant
{
    public function handle(Request $request, Closure $next)
    {
        if (tenant()) {
            // Redirige vers dashboard tenant
            return redirect()->route('dashboard') ;
        }

        return $next($request) ; // domaine central
    }
}
