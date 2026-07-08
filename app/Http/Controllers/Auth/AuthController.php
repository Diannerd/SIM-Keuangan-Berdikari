<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    /* ══════════════════════════════════════════════════════
     |  SHOW LOGIN PAGE
     * ══════════════════════════════════════════════════════ */
    public function showLogin()
    {
        // Kalau sudah login, redirect langsung ke dashboard
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    /* ══════════════════════════════════════════════════════
     |  HANDLE LOGIN
     * ══════════════════════════════════════════════════════ */
    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $remember = $request->boolean('remember');

        // Coba login
        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            // Log aktivitas login
            activity()
                ->causedBy(Auth::user())
                ->log('Login ke sistem dari IP: ' . $request->ip());

            return redirect()->intended(route('dashboard'));
        }

        // Login gagal → kembali ke form dengan error
        return back()
            ->withErrors(['email' => 'Email atau kata sandi salah.'])
            ->withInput($request->only('email', 'remember'));
    }

    /* ══════════════════════════════════════════════════════
     |  HANDLE REGISTER (hanya bisa dilakukan oleh Admin)
     * ══════════════════════════════════════════════════════ */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'unique:users,email'],
            'no_telp'  => ['nullable', 'string', 'max:20'],
            'role'     => ['required', 'in:admin,petugas'],
            'password' => ['required', 'confirmed',
                Password::min(8)->letters()->numbers()
            ],
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak valid.',
            'email.unique'       => 'Email sudah terdaftar.',
            'role.required'      => 'Role / jabatan wajib dipilih.',
            'role.in'            => 'Role tidak valid.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'no_telp'  => $request->no_telp,
            'role'     => $request->role,
            'password' => Hash::make($request->password),
        ]);

        // Log aktivitas pembuatan akun
        activity()
            ->causedBy(Auth::user())
            ->performedOn($user)
            ->log('Membuat akun baru: ' . $user->name . ' (' . $user->role . ')');

        return redirect()->route('login')
            ->with('status', 'Akun berhasil dibuat! Silakan masuk dengan akun baru.');
    }

    /* ══════════════════════════════════════════════════════
     |  LOGOUT
     * ══════════════════════════════════════════════════════ */
    public function logout(Request $request)
    {
        // Log aktivitas logout sebelum session dihapus
        activity()
            ->causedBy(Auth::user())
            ->log('Logout dari sistem.');

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
