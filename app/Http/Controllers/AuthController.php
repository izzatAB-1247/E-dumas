<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;

class AuthController extends Controller
{
    /* ─── LOGIN ────────────────────────── */

    public function loginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'email'    => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        if (Auth::attempt([
            'email'    => $request->string('email'),
            'password' => $request->string('password'),
        ], $request->boolean('remember'))) {

            $request->session()->regenerate();
            return $this->redirectByRole();
        }

        return redirect()->back()
            ->with('error', 'Email atau password tidak benar.')
            ->withInput(['email' => $request->string('email')]);
    }
private function redirectByRole(): RedirectResponse
{
    return match (Auth::user()->role) {
        'pimpinan' => redirect()->route('pimpinan.dashboard'),
        'admin'    => redirect()->route('admin.dashboard'), // ← UBAH INI
        default    => redirect()->route('pengaduan.create'),
    };
}
    /* ─── REGISTER ─────────────────────── */

    public function registerForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectByRole();
        }
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'name'                 => ['required', 'string', 'max:255'],
            'email'                => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password'             => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = User::create([
            'name'     => $request->string('name'),
            'email'    => $request->string('email'),
            'password' => Hash::make($request->string('password')),
            'role'     => 'pengadu',
        ]);

        Auth::login($user);

        return redirect()->route('pengaduan.create')
            ->with('success', 'Akun berhasil dibuat! Selamat datang.');
    }

    /* ─── LOGOUT ───────────────────────── */

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
