<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') | MIST</title>
    
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    
    <style>
        body { font-family: 'Instrument Sans', sans-serif; background-color: #f8fafc; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="flex min-h-screen">

    <aside class="w-72 bg-[#0d1b3e] text-white flex flex-col fixed h-full shadow-xl z-20">
        <div class="p-8 border-b border-white/10 text-center">
            <img src="https://mist.hasnurgroup.com/wp-content/uploads/2025/12/HASNUR-LOGO.png" class="h-10 mx-auto mb-2">
            <p class="text-[10px] tracking-[0.3em] font-bold text-blue-400">ADMIN PANEL</p>
        </div>

        <nav class="p-4 space-y-2 flex-grow">
            {{-- Logout button moved to bottom --}}
            <a href="{{ route('admin.assets.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition {{ request()->routeIs('admin.assets*') ? 'bg-blue-600 text-white' : 'text-gray-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" /></svg>
                <span class="text-sm font-semibold">Asset Management</span>
            </a>

            <a href="{{ route('admin.list-asset') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition {{ request()->routeIs('admin.list-asset*') ? 'bg-blue-600 text-white' : 'text-gray-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                <span class="text-sm font-semibold">List Asset</span>
            </a>

            <a href="{{ route('admin.id-management') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition {{ request()->routeIs('admin.id-management*') ? 'bg-blue-600 text-white' : 'text-gray-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" /></svg>
                <span class="text-sm font-semibold">ID Registry</span>
            </a>

            <a href="{{ route('admin.catalog.index') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition {{ request()->routeIs('admin.catalog*') ? 'bg-blue-600 text-white' : 'text-gray-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                <span class="text-sm font-semibold">Asset Catalog</span>
            </a>

            <a href="{{ route('admin.users') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition {{ request()->routeIs('admin.users*') ? 'bg-blue-600 text-white' : 'text-gray-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                <span class="text-sm font-semibold">User Management</span>
            </a>

            <a href="{{ route('admin.popup') }}" class="flex items-center gap-3 px-4 py-3 rounded-xl hover:bg-white/5 transition {{ request()->routeIs('admin.popup*') ? 'bg-blue-600 text-white' : 'text-gray-400' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" /></svg>
                <span class="text-sm font-semibold">Pop Up</span>
            </a>
        </nav>

        <div class="p-6 border-t border-white/10 flex flex-col gap-3">
            <a href="/homepage" class="text-xs text-gray-400 hover:text-white transition uppercase font-bold tracking-widest flex items-center gap-2">
                ← Back to Portal
            </a>
            @auth
                <form method="POST" action="{{ route('ess.logout') }}">
                    @csrf
                    <button type="submit" class="w-full bg-red-600 text-white rounded-xl py-2 font-bold hover:bg-red-700 transition-all mt-2">Logout</button>
                </form>
            @endauth
        </div>
    </aside>

    <main class="ml-72 flex-1 bg-white min-h-screen">
        <header class="h-16 border-b border-gray-100 flex items-center justify-between px-10 sticky top-0 bg-white z-10">
            <h2 class="text-sm font-bold text-gray-400 uppercase tracking-widest">
                @yield('title', 'System Overview')
            </h2>
            <div class="flex items-center gap-3">
                @auth
                    <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
                        <button @click="open = !open" class="flex items-center gap-2 text-xs font-bold text-gray-800 focus:outline-none">
                            <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center text-white font-bold text-xs">A</div>
                            <span>{{ Auth::user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                        </button>
                        <div x-show="open" x-transition class="absolute right-0 mt-2 w-40 bg-white rounded shadow-lg border border-gray-100 py-2 z-50" @mouseenter="open = true" @mouseleave="open = false">
                            <a href="#" class="block px-4 py-2 text-gray-700 hover:bg-gray-100">Profile</a>
                            <form method="POST" action="{{ route('ess.logout') }}">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">Logout</button>
                            </form>
                        </div>
                    </div>
                @else
                    <span class="text-xs font-bold text-gray-800">Admin MIST</span>
                @endauth
            </div>
        </header>

        <div class="p-10">
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 text-sm font-semibold rounded-r-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm font-semibold rounded-r-xl">
                    {{ session('error') }}
                </div>
            @endif

            @yield('admin_content')
        </div>
    </main>

</body>
</html>