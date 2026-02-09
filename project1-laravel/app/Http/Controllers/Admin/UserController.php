<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required|in:admin,user',
            'no_handphone' => 'nullable|string',
            'posisi' => 'nullable|string',
            'sbu' => 'nullable|string',
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'no_handphone' => $request->no_handphone,
            'posisi' => $request->posisi,
            'sbu' => $request->sbu,
        ]);
        return redirect()->route('admin.users')->with('success', 'User berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->route('admin.users')->with('success', 'User berhasil dihapus!');
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required|in:admin,user',
            'no_handphone' => 'nullable|string',
            'posisi' => 'nullable|string',
            'sbu' => 'nullable|string',
        ]);
        $user = User::findOrFail($id);
        $user->role = $request->role;
        $user->no_handphone = $request->no_handphone;
        $user->posisi = $request->posisi;
        $user->sbu = $request->sbu;
        $user->save();
        return redirect()->route('admin.users')->with('success', 'User berhasil diubah!');
    }
}
