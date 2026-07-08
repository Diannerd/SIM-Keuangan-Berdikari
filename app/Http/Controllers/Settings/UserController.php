<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::query();

        // Filter Role
        if ($request->role) {
            $query->where('role', $request->role);
        }

        // Search
        if ($request->q) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', "%{$request->q}%")
                  ->orWhere('email', 'like', "%{$request->q}%");
            });
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('settings.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'role'     => 'required|in:admin,petugas',
            'password' => ['required', Password::defaults()],
            'no_telp'  => 'nullable|string|max:20',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'role'     => $data['role'],
            'password' => Hash::make($data['password']),
            'no_telp'  => $data['no_telp'],
        ]);

        activity()->causedBy(auth()->user())
            ->performedOn($user)
            ->log("Menambahkan pengguna baru: {$user->name} ({$user->role})");

        return back()->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:users,email,'.$user->id,
            'role'    => 'required|in:admin,petugas',
            'no_telp' => 'nullable|string|max:20',
        ]);

        $user->update($data);

        // Fitur Reset Password (jika diisi)
        if ($request->filled('password')) {
            $request->validate(['password' => Password::defaults()]);
            $user->update(['password' => Hash::make($request->password)]);
        }

        activity()->causedBy(auth()->user())
            ->performedOn($user)
            ->log("Memperbarui data pengguna: {$user->name}");

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun sendiri.');
        }

        $name = $user->name;
        $user->delete();

        activity()->causedBy(auth()->user())
            ->log("Menghapus pengguna: {$name}");

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }
}
