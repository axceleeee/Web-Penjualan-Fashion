<?php

// app/Http/Middleware/BlockAdminFromUserOnlyPages.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class BlockAdminFromUserOnlyPages
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->is_admin == 1) {
            return redirect('/')->with('error', 'Admin tidak diizinkan mengakses fitur ini.');
        }

        return $next($request);
    }
}
