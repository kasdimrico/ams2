@extends('layouts.app')

@section('title', 'MIST Portal | Hasnur Group')

@section('content')
<main class="container mx-auto px-8 lg:px-16 pt-20 pb-20 flex-grow">
    <div class="max-w-4xl mb-16 animate-fade-in">
        <h3 class="text-lg font-medium mb-2 text-blue-200">
            Hi <span class="font-bold text-white uppercase">{{ request('nrp', 'mist_user') }}</span>, welcome to
        </h3>
        <h1 class="text-5xl lg:text-7xl font-bold leading-tight tracking-tight text-white">
            Management Information <br> System & Technology <br> Portal
        </h1>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mt-12">
        
        <div class="glass-card rounded-[2rem] p-8 text-gray-800 flex flex-col bg-white">
            <div class="w-14 h-14 bg-blue-100 rounded-2xl flex items-center justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>
            <h4 class="text-xl font-bold mb-3 tracking-tight">IT Asset Management</h4>
            <p class="text-[13px] text-gray-500 leading-relaxed mb-6">Anda dapat melakukan permohonan pengadaan perangkat IT disini.</p>
            <a href="{{ route('admin.list-asset') }}" class="mt-auto text-sm font-bold text-blue-600 flex items-center gap-2 hover:gap-3 transition-all">
                Explore <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </a>
        </div>

        <div class="glass-card rounded-[2rem] p-8 text-gray-800 flex flex-col bg-white">
            <div class="w-14 h-14 bg-purple-100 rounded-2xl flex items-center justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                </svg>
            </div>
            <h4 class="text-xl font-bold mb-3 tracking-tight">IT Project Management</h4>
            <p class="text-[13px] text-gray-500 leading-relaxed mb-6">Anda dapat melakukan permohonan pengembangan proyek IT disini.</p>
            <button class="mt-auto text-sm font-bold text-purple-600 flex items-center gap-2 hover:gap-3 transition-all">
                Explore <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </button>
        </div>

        <div class="glass-card rounded-[2rem] p-8 text-gray-800 flex flex-col bg-white">
            <div class="w-14 h-14 bg-orange-100 rounded-2xl flex items-center justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                </svg>
            </div>
            <h4 class="text-xl font-bold mb-3 tracking-tight">IT Access & License</h4>
            <p class="text-[13px] text-gray-500 leading-relaxed mb-6">Anda dapat melakukan permohonan dan modifikasi akses IT disini.</p>
            <button class="mt-auto text-sm font-bold text-orange-600 flex items-center gap-2 hover:gap-3 transition-all">
                Explore <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </button>
        </div>

        <div class="glass-card rounded-[2rem] p-8 text-gray-800 flex flex-col bg-white">
            <div class="w-14 h-14 bg-emerald-100 rounded-2xl flex items-center justify-center mb-6">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                </svg>
            </div>
            <h4 class="text-xl font-bold mb-3 tracking-tight">Request Center</h4>
            <p class="text-[13px] text-gray-500 leading-relaxed mb-6">Pusat bantuan dan pelaporan kendala IT operasional harian.</p>
            <button class="mt-auto text-sm font-bold text-emerald-600 flex items-center gap-2 hover:gap-3 transition-all">
                Explore <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" /></svg>
            </button>
        </div>
    </div>
</main>
@endsection