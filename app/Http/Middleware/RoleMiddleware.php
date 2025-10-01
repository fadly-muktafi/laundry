<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, $roles): Response
    {
        if (Auth::check()) {
            // Pisahkan role menjadi array (contoh: "admin,kasir,owner")
            $rolesArray = explode(',', $roles);

            if (in_array(Auth::user()->role, $rolesArray)) {
                return $next($request);
            }
        }

        return redirect('/login')->with('error', 'Akses ditolak!');
    }
}