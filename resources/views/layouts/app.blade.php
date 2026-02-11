<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MIST Portal | Hasnur Group</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        body { font-family: 'Instrument Sans', sans-serif; background-color: #0d1b3e; color: white; }
        .bg-portal {
            background: radial-gradient(circle at top right, #1e3a8a, #0d1b3e 70%);
            background-attachment: fixed;
        }
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 10px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(255,255,255,0.2); }
        
        .aspect-video { aspect-ratio: 16 / 9; }
    </style>
</head>
<body class="bg-portal min-h-screen flex flex-col">

    <nav class="flex items-center justify-between px-8 py-4 bg-black/10 backdrop-blur-md border-b border-white/10 sticky top-0 z-50">
        <div class="flex items-center gap-4">
            <a href="{{ route('homepage') }}">
                <img src="https://mist.hasnurgroup.com/wp-content/uploads/2025/12/HASNUR-LOGO.png" alt="Hasnur" class="h-9 w-auto">
            </a>
            <div class="leading-tight border-l border-white/10 pl-4 hidden md:block uppercase tracking-wider">
                <h1 class="text-[12px] font-bold">IT Self Service Portal</h1>
                <p class="text-[9px] text-gray-400">Hasnur Group</p>
            </div>
        </div>

        <div class="flex items-center gap-6">
            <div class="hidden lg:flex items-center gap-6 text-[11px] font-bold uppercase tracking-widest text-gray-300">
                <a href="#" class="hover:text-yellow-400 transition-colors">IT Asset</a>
                <a href="#" class="hover:text-yellow-400 transition-colors">IT Project</a>
                <a href="#" class="hover:text-yellow-400 transition-colors">IT Access</a>
                <a href="{{ route('admin.dashboard') }}" class="text-yellow-500 hover:text-yellow-400">Administrator</a>
            </div>

            @auth
                <div x-data="{ open: false }" class="relative" @mouseenter="open = true" @mouseleave="open = false">
                    <button @click="open = !open" class="flex items-center gap-2 text-xs font-bold text-white focus:outline-none">
                        <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center border border-white/20 shadow-lg">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                        </div>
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
                <span class="text-xs font-bold hidden sm:block">{{ request('nrp', 'MIST_USER') }}</span>
            @endauth
            {{-- Hapus foto profile di luar dropdown, hanya tampil di dalam tombol dropdown --}}
        </div>
    </nav>

    <div class="flex-grow">
        @yield('content')
    </div>

    <footer class="py-6 px-8 bg-black/20 border-t border-white/5 backdrop-blur-sm">
        <div class="container mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
            <p class="text-[10px] text-gray-500 uppercase tracking-[0.2em]">
                &copy; 2026 <span class="text-white">Hasnur Group</span> - MIST Department
            </p>
            <div class="flex gap-6 text-[10px] text-gray-500 font-bold uppercase tracking-widest">
                <a href="#" class="hover:text-white transition-colors">Support</a>
                <a href="#" class="hover:text-white transition-colors">Privacy</a>
            </div>
        </div>
    </footer>


    {{--
        CUKUP PANGGIL DI SINI SEKALI SAJA.
        Pastikan file resources/views/components/popup-announcement.blade.php sudah diisi dengan kode TERBARU yang saya berikan sebelumnya.
    --}}
    @include('components.popup-announcement')

</body>
</html>