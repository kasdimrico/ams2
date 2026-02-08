@extends('layouts.admin')
@section('title', 'Users')

@section('admin_content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">User Management</h1>
    <p class="text-gray-500 text-sm italic">Pengaturan hak akses Administrator dan sinkronisasi data MIST.</p>
</div>

<div class="bg-white rounded-3xl border border-gray-100 shadow-sm overflow-hidden">
    <table class="w-full text-left text-sm">
        <thead class="bg-gray-50 text-gray-400 font-bold uppercase text-[10px] tracking-[0.2em]">
            <tr>
                <th class="px-8 py-5">Employee</th>
                <th class="px-8 py-5">NRP</th>
                <th class="px-8 py-5">Role</th>
                <th class="px-8 py-5 text-right">Action</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-50">
            <tr class="hover:bg-blue-50/30 transition-all">
                <td class="px-8 py-5 flex items-center gap-3">
                    <div class="w-10 h-10 bg-[#0d1b3e] rounded-full flex items-center justify-center text-white font-bold">A</div>
                    <div>
                        <p class="font-bold text-gray-900 uppercase">Admin MIST</p>
                        <p class="text-[10px] text-gray-400">admin.mist@hasnurgroup.com</p>
                    </div>
                </td>
                <td class="px-8 py-5 font-mono text-xs">882001</td>
                <td class="px-8 py-5"><span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-[10px] font-black uppercase">Administrator</span></td>
                <td class="px-8 py-5 text-right text-blue-600 font-bold hover:underline cursor-pointer tracking-widest uppercase text-[10px]">Change Role</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection