<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // PERBAIKAN: Jangan redirect ke 'dashboard' (route tidak ada)
        // Redirect ke home atau halaman yang sesuai dengan role user
        if (!in_array(Auth::user()->role, $roles)) {
            // Redirect berdasarkan role mereka
            return match(Auth::user()->role) {
                'admin' => redirect()->route('admin.dashboard')->with('error', 'Akses ditolak.'),
                'pimpinan' => redirect()->route('pimpinan.dashboard')->with('error', 'Akses ditolak.'),
                default => redirect()->route('pengaduan.create')->with('error', 'Akses ditolak.'),
            };
        }

        return $next($request);
    }
}