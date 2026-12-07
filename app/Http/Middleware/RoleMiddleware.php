<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // Pastikan pengguna sudah login
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        // Ambil role pengguna
        $user = auth()->user();
        $userRole = $user->role?->name;

        // Periksa apakah role diizinkan
        if (!$userRole || !in_array($userRole, $roles, true)) {
            abort(403, 'Maaf, kamu tidak memiliki akses ke halaman ini.');
        }

        // Pastikan akun aktif
        if (!$user->is_active) {
            auth()->logout();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun kamu sedang dinonaktifkan.']);
        }

        return $next($request);
    }
}
