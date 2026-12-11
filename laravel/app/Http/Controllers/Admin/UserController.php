<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('roles')->orderBy('name')->get();
        $roles = Role::all(); // Ambil daftar role dari Spatie
        return view('admin.users', compact('users', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users',
            'password' => 'required|string|min:6',
            'role' => 'required|exists:roles,name',
        ]);

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => strtolower($request->role), // Fallback untuk kolom string
        ]);

        // Assign role via Spatie
        $user->assignRole($request->role);

        return response()->json(['success' => true, 'message' => 'User berhasil ditambahkan.']);
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|exists:roles,name',
        ]);

        $data = [
            'name' => $request->name,
            'username' => $request->username,
            'role' => strtolower($request->role),
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        // Sync role Spatie (hapus role lama, pasang role baru)
        $user->syncRoles([$request->role]);

        return response()->json(['success' => true, 'message' => 'User berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        
        // Cegah Admin menghapus dirinya sendiri
        if ($user->id === auth()->id()) {
            return response()->json(['success' => false, 'message' => 'Anda tidak bisa menghapus akun sendiri.'], 403);
        }

        $user->delete();
        return response()->json(['success' => true, 'message' => 'User berhasil dihapus.']);
    }
}