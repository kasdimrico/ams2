@extends('layouts.admin')
@section('title', 'Users')

@section('admin_content')

<div x-data="{ openModal: false }">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">User Management</h1>
            <p class="text-gray-500 text-sm italic">Pengaturan hak akses Administrator dan User.</p>
        </div>
        <button @click="openModal = true" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition-all">+ Tambah User</button>
    </div>

    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">{{ session('success') }}</div>
    @endif

    <!-- Modal Tambah User -->
    <div x-show="openModal" x-cloak class="fixed inset-0 flex items-center justify-center z-50 bg-black/40">
        <div @click.away="openModal = false" class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-md relative">
            <button @click="openModal = false" class="absolute top-3 right-3 text-gray-400 hover:text-red-500 text-xl">&times;</button>
            <h2 class="font-bold mb-4 text-lg">Tambah User Baru</h2>
            <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-4">
                @csrf
                <input type="text" name="name" placeholder="Nama" class="border px-3 py-2 rounded w-full" required>
                <input type="email" name="email" placeholder="Email" class="border px-3 py-2 rounded w-full" required>
                <input type="text" name="no_handphone" placeholder="No. HP" class="border px-3 py-2 rounded w-full">
                <input type="text" name="posisi" placeholder="Posisi" class="border px-3 py-2 rounded w-full">
                <input type="text" name="sbu" placeholder="Organizational Unit (SBU)" class="border px-3 py-2 rounded w-full">
                <input type="password" name="password" placeholder="Password" class="border px-3 py-2 rounded w-full" required>
                <select name="role" class="border px-3 py-2 rounded w-full" required>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
                <div class="flex justify-end gap-2">
                    <button type="button" @click="openModal = false" class="px-4 py-2 rounded bg-gray-200 text-gray-700">Batal</button>
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Tambah</button>
                </div>
            </form>
            @if($errors->any())
                <div class="text-red-600 mt-2 text-sm">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    <!-- Tabel User Baru -->
    <div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left text-sm">
            <thead class="bg-gray-50 text-gray-400 font-bold uppercase text-[10px] tracking-[0.2em]">
                <tr>
                    <th class="px-4 py-5">NRP</th>
                    <th class="px-4 py-5">Nama</th>
                    <th class="px-4 py-5">Email</th>
                    <th class="px-4 py-5">Entitas</th>
                    <th class="px-4 py-5">Role</th>
                    <th class="px-4 py-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($users as $user)
                <tr class="hover:bg-blue-50/30 transition-all">
                    <td class="px-4 py-5">{{ $user->nrp }}</td>
                    <td class="px-4 py-5">{{ $user->name }}</td>
                    <td class="px-4 py-5">{{ $user->email }}</td>
                    <td class="px-4 py-5">{{ $user->entitas }}</td>
                    <td class="px-4 py-5">{{ ucfirst($user->role) }}</td>
                    <td class="px-4 py-5 text-right">
                        <button @click="$dispatch('open-edit-{{ $user->id }}')" class="text-blue-600 font-bold hover:underline text-xs mr-2">Edit</button>
                        <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin hapus user ini?')" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 font-bold hover:underline text-xs">Hapus</button>
                        </form>
                    </td>
                </tr>
                <!-- Modal Edit User -->
                <div x-data="{ show: false }" x-on:open-edit-{{ $user->id }}.window="show = true" x-show="show" x-cloak class="fixed inset-0 flex items-center justify-center z-50 bg-black/40">
                    <div @click.away="show = false" class="bg-white rounded-2xl shadow-lg p-8 w-full max-w-md relative">
                        <button @click="show = false" class="absolute top-3 right-3 text-gray-400 hover:text-red-500 text-xl">&times;</button>
                        <h2 class="font-bold mb-4 text-lg">Edit User</h2>
                        <form action="{{ route('admin.users.updateRole', $user->id) }}" method="POST" class="space-y-4">
                            @csrf
                            @method('PATCH')
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-xs font-semibold">NRP</label>
                                    <input type="text" value="{{ $user->nrp }}" class="border px-3 py-2 rounded w-full bg-gray-100" readonly>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Nama</label>
                                    <input type="text" value="{{ $user->name }}" class="border px-3 py-2 rounded w-full bg-gray-100" readonly>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Entitas</label>
                                    <input type="text" value="{{ $user->entitas }}" class="border px-3 py-2 rounded w-full bg-gray-100" readonly>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Email</label>
                                    <input type="text" value="{{ $user->email }}" class="border px-3 py-2 rounded w-full bg-gray-100" readonly>
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">No. HP</label>
                                    <input type="text" name="no_handphone" value="{{ $user->no_handphone }}" class="border px-3 py-2 rounded w-full">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Posisi</label>
                                    <input type="text" name="posisi" value="{{ $user->posisi }}" class="border px-3 py-2 rounded w-full">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Organizational Unit (SBU)</label>
                                    <input type="text" name="sbu" value="{{ $user->sbu }}" class="border px-3 py-2 rounded w-full">
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold">Role</label>
                                    <select name="role" class="border px-3 py-2 rounded w-full">
                                        <option value="user" @if($user->role=='user') selected @endif>User</option>
                                        <option value="admin" @if($user->role=='admin') selected @endif>Admin</option>
                                    </select>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 mt-4">
                                <button type="button" @click="show = false" class="px-4 py-2 rounded bg-gray-200 text-gray-700">Batal</button>
                                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan</button>
                            </div>
                        </form>
                    </div>
                </div>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Tabel user hanya satu, sudah ada di dalam x-data di atas -->
@endsection