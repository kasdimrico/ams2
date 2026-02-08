@extends('layouts.app')

@section('content')
<div class="flex min-h-[calc(100vh-68px)]" x-data="{ menu: 'catalog' }">
    
    <aside class="w-72 bg-black/20 backdrop-blur-xl border-r border-white/10 p-6 flex flex-col sticky top-[68px] h-[calc(100vh-68px)]">
        <div class="mb-10 ml-2">
            <h2 class="text-xs font-bold text-blue-400 uppercase tracking-[0.3em]">Administrator</h2>
            <p class="text-[10px] text-gray-500 mt-1 italic">Control Panel v1.0</p>
        </div>
        
        <nav class="flex flex-col gap-2">
            <button @click="menu = 'catalog'" 
                :class="menu === 'catalog' ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-400 hover:bg-white/5 hover:text-white'"
                class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                </svg>
                <span class="text-sm font-bold tracking-wide uppercase">Asset Catalog</span>
            </button>

            <button @click="menu = 'users'" 
                :class="menu === 'users' ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-400 hover:bg-white/5 hover:text-white'"
                class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                </svg>
                <span class="text-sm font-bold tracking-wide uppercase">User Management</span>
            </button>

            <button @click="menu = 'popup'" 
                :class="menu === 'popup' ? 'bg-blue-600 text-white shadow-lg' : 'text-gray-400 hover:bg-white/5 hover:text-white'"
                class="flex items-center gap-3 px-4 py-3.5 rounded-2xl transition-all duration-300 group">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
                <span class="text-sm font-bold tracking-wide uppercase">Management Pop Up</span>
            </button>
        </nav>
    </aside>

    <main class="flex-1 p-10 bg-black/5">
        
        <div x-show="menu === 'catalog'" x-transition>
            <div class="flex justify-between items-end mb-8">
                <div>
                    <h1 class="text-4xl font-bold tracking-tight text-white">IT Asset Catalog</h1>
                    <p class="text-blue-300 text-sm mt-2">Kelola inventaris perangkat keras dan lisensi Hasnur Group.</p>
                </div>
                <button class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-bold text-sm transition-all">+ Add Asset</button>
            </div>

            <div class="glass-card overflow-hidden">
                <div class="p-4 bg-gray-50/50 border-b border-gray-100 flex gap-4">
                    <input type="text" placeholder="Search asset..." class="flex-1 px-4 py-2 rounded-lg border border-gray-200 text-sm text-gray-800 outline-none focus:ring-2 focus:ring-blue-500">
                    <select class="px-4 py-2 rounded-lg border border-gray-200 text-sm text-gray-800 outline-none">
                        <option>All Categories</option>
                        <option>Hardware</option>
                        <option>Software</option>
                    </select>
                </div>
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-[11px] uppercase text-gray-400 font-bold">
                        <tr>
                            <th class="px-6 py-4">Asset Name</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Stock</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="bg-white hover:bg-blue-50/50 transition-colors">
                            <td class="px-6 py-4 font-bold text-gray-900">MacBook Pro M3 14"</td>
                            <td class="px-6 py-4"><span class="px-2 py-1 bg-blue-100 text-blue-600 rounded-md text-[10px] font-bold">HARDWARE</span></td>
                            <td class="px-6 py-4"><span class="text-green-500 font-bold">● Available</span></td>
                            <td class="px-6 py-4 font-medium text-gray-500">15 Units</td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-blue-600 font-bold hover:underline">Edit</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="menu === 'users'" x-transition>
            <div class="mb-8">
                <h1 class="text-4xl font-bold tracking-tight text-white">User Management</h1>
                <p class="text-green-300 text-sm mt-2">Daftar pengguna dan pengaturan hak akses (Role).</p>
            </div>

            <div class="glass-card overflow-hidden">
                <table class="w-full text-left text-sm text-gray-600">
                    <thead class="bg-gray-50 text-[11px] uppercase text-gray-400 font-bold">
                        <tr>
                            <th class="px-6 py-4">Employee info</th>
                            <th class="px-6 py-4">NRP</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Last Login</th>
                            <th class="px-6 py-4 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <tr class="bg-white hover:bg-green-50/50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center font-bold text-gray-500 text-xs text-center">JD</div>
                                    <span class="font-bold text-gray-900">John Doe</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 font-mono text-xs">20240001</td>
                            <td class="px-6 py-4"><span class="px-2 py-1 bg-purple-100 text-purple-600 rounded-md text-[10px] font-bold italic">ADMINISTRATOR</span></td>
                            <td class="px-6 py-4 text-gray-400 text-xs">2 mins ago</td>
                            <td class="px-6 py-4 text-right">
                                <button class="text-gray-400 hover:text-red-500 font-bold">Revoke Access</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="menu === 'popup'" x-transition>
            <div class="mb-8">
                <h1 class="text-4xl font-bold tracking-tight text-white">Management Pop Up</h1>
                <p class="text-orange-300 text-sm mt-2">Atur pengumuman yang muncul saat portal diakses.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="glass-card p-8">
                    <h3 class="text-lg font-bold text-gray-900 mb-6">Create New Announcement</h3>
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Pop Up Title</label>
                            <input type="text" placeholder="e.g. Maintenance Schedule" class="w-full px-4 py-3 rounded-xl border border-gray-100 bg-gray-50 outline-none focus:ring-2 focus:ring-orange-500 text-gray-800 font-medium">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Display Location</label>
                            <select class="w-full px-4 py-3 rounded-xl border border-gray-100 bg-gray-50 outline-none focus:ring-2 focus:ring-orange-500 text-gray-800">
                                <option>Login Page</option>
                                <option>Homepage Dashboard</option>
                                <option>All Pages</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-400 uppercase mb-2">Message Content</label>
                            <textarea rows="4" placeholder="Type your message here..." class="w-full px-4 py-3 rounded-xl border border-gray-100 bg-gray-50 outline-none focus:ring-2 focus:ring-orange-500 text-gray-800"></textarea>
                        </div>
                        <button class="w-full py-4 bg-orange-600 text-white rounded-xl font-bold shadow-lg shadow-orange-900/20 hover:bg-orange-700 transition-all">Publish Pop Up</button>
                    </div>
                </div>

                <div class="border-2 border-dashed border-white/10 rounded-[2rem] p-8 flex flex-col items-center justify-center text-center">
                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-4 text-gray-500">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                    </div>
                    <p class="text-gray-400 font-medium">Pop-up Preview will appear here</p>
                    <p class="text-[10px] text-gray-600 uppercase mt-2 tracking-widest">Live Editor</p>
                </div>
            </div>
        </div>

    </main>
</div>

<script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
@endsection