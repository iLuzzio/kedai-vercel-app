<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    private const ROLES = ['admin', 'kasir'];

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));
        $role = (string) $request->query('role');

        $users = User::query()
            ->when($q !== '', fn ($w) => $w->where(
                fn ($x) => $x->where('name', 'like', "%{$q}%")->orWhere('username', 'like', "%{$q}%")
            ))
            ->when(in_array($role, self::ROLES, true), fn ($w) => $w->where('role', $role))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('pengguna.index', [
            'users'     => $users,
            'q'         => $q,
            'role'      => $role,
        ]);
    }

    public function create(): View
    {
        return view('pengguna.form', ['user' => new User()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:70'],
            'username' => ['required', 'string', 'max:30', 'alpha_dash', 'unique:users,username'],
            'role'     => ['required', Rule::in(self::ROLES)],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        User::create($data);

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('pengguna.form', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:70'],
            'username' => ['required', 'string', 'max:30', 'alpha_dash', Rule::unique('users', 'username')->ignore($user->id)],
            'role'     => ['required', Rule::in(self::ROLES)],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('pengguna.index')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['hapus' => 'Anda tidak dapat menghapus akun yang sedang digunakan.']);
        }


        $user->delete(); // soft delete: riwayat transaksi tetap utuh

        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
