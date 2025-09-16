<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $roles = null)
    {
        $user = Auth::user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $allowed = array_filter(array_map('trim', explode(',', (string) $roles)));

        if (empty($allowed) || in_array($user->role, $allowed, true)) {
            return $next($request);
        }

        abort(403, 'Akses ditolak.');
    }
}
