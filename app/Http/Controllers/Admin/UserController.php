<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('role');

        if ($request->role) {
            $query->where('role_id', $request->role);
        }

        if ($request->status) {
            $query->where('status', $request->status);
        }

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_lengkap', 'like', '%' . $request->search . '%')
                    ->orWhere('email', 'like', '%' . $request->search . '%')
                    ->orWhere('username', 'like', '%' . $request->search . '%');
            });
        }

        $users = $query->latest()->paginate(20);
        $roles = Role::all();

        return view('admin.users.index', compact('users', 'roles'));
    }

    public function show(User $user)
    {
        $user->load(['role', 'blogPosts', 'forumTopics', 'blogComments']);
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'username' => 'nullable|string|max:100|unique:users,username,' . $user->id,
            'role_id' => 'required|exists:roles,id',
            'status' => 'required|in:aktif,nonaktif,banned',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('admin.users.index')->with('success', 'User berhasil diperbarui!');
    }

    public function ban(User $user)
    {
        // Check if user is admin (role_id = 1)
        if ($user->role_id === 1) {
            return back()->with('error', 'Admin tidak dapat di-ban!');
        }

        $user->update(['status' => 'banned']);
        return back()->with('success', 'User berhasil di-ban!');
    }

    public function unban(User $user)
    {
        $user->update(['status' => 'aktif']);
        return back()->with('success', 'User berhasil di-unban!');
    }

    public function destroy(User $user)
    {
        // Check if user is admin (role_id = 1)
        if ($user->role_id === 1) {
            return back()->with('error', 'Admin tidak dapat dihapus!');
        }

        // Check if trying to delete own account
        if ($user->id === Auth::id()) {
            return back()->with('error', 'Anda tidak dapat menghapus akun sendiri!');
        }

        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User berhasil dihapus!');
    }
}
