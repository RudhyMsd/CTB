<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class ManajemenAdminController extends Controller
{
    public function index()
    {
        return view('admin.manajemen-admin.index', ['items' => User::latest()->get()]);
    }

    public function create()
    {
        return view('admin.manajemen-admin.form', ['item' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', 'in:'.implode(',', [User::ROLE_USER, User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])],
        ]);

        $user = User::create($data);
        ActivityLogger::log('create', 'account', 'Membuat akun: '.$user->email);

        return redirect()->route('admin.manajemen-admin.index')->with('success', 'Akun berhasil dibuat.');
    }

    public function edit(User $user)
    {
        return view('admin.manajemen-admin.form', ['item' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email,'.$user->id],
            'password' => ['nullable', 'string', 'min:6'],
            'role' => ['required', 'in:'.implode(',', [User::ROLE_USER, User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN])],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $user->update($data);
        ActivityLogger::log('update', 'account', 'Memperbarui akun: '.$user->email);

        return redirect()->route('admin.manajemen-admin.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->withErrors(['message' => 'Anda tidak dapat menghapus akun sendiri.']);
        }

        ActivityLogger::log('delete', 'account', 'Menghapus akun: '.$user->email);
        $user->delete();

        return redirect()->route('admin.manajemen-admin.index')->with('success', 'Akun berhasil dihapus.');
    }
}