<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class CekRole
{
    public function handle(Request $request,
                           Closure $next,
                           $role): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (Auth::user()->role !== $role) {

            abort(
                403,
                'Akses Ditolak! Anda tidak memiliki izin.'
            );

        }

        return $next($request);
    }
}