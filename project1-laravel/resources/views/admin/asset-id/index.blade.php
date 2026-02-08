@extends('layouts.admin')
@section('title', 'Asset ID Registry')

@section('admin_content')
<div class="max-w-6xl mx-auto text-left">
    {{-- Header Section --}}
    <div class="mb-8 flex justify-between items-center">
        <div>
            <h1 class="text-3xl font-black text-gray-900 tracking-tight uppercase">ID Management</h1>
            <p class="text-sm text-gray-500 font-medium">Kelola pool Asset ID dan import data dari Excel.</p>
        </div>
        <a href="{{ route('admin.list-asset') }}" class="text-xs font-bold text-gray-400 hover:text-blue-600 transition-colors uppercase tracking-widest flex items-center gap-2">
            &larr; Back to Inventory
        </a>
    </div>

    {{-- Alert Messages --}}
    @if(session('success'))
        <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 text-xs font-bold rounded-r-xl shadow-sm">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-12 gap-8">
        
        {{-- LEFT COLUMN: Input & Import --}}
        <div class="col-span-12 lg:col-span-5 space-y-6">
            
            {{-- Form 1: Manual Register --}}
            <div class="bg-white rounded-[32px] p-8 border border-gray-100 shadow-sm">
                <h2 class="text-sm font-black text-gray-800 uppercase tracking-widest mb-6 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span>
                    Register New ID
                </h2>
                
                @if($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 text-[10px] font-bold rounded-r-xl">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('admin.id-management.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label class="text-[10px] font-black text-gray-400 uppercase mb-2 block tracking-widest">Asset ID Code</label>
                        <input type="text" name="asset_code" required 
                               class="w-full bg-gray-50 border-gray-200 rounded-2xl px-6 py-4 font-mono text-sm uppercase focus:ring-2 focus:ring-blue-500 outline-none transition-all" 
                               placeholder="AST-2026-XXX">
                    </div>
                    <button type="submit" class="w-full bg-[#0d1b3e] text-white font-bold py-4 rounded-2xl hover:bg-blue-700 transition-all uppercase text-[10px] tracking-[0.2em] shadow-lg shadow-blue-900/10">
                        Save to Registry
                    </button>
                </form>
            </div>

            {{-- Form 2: Bulk Import Excel --}}
            <div class="bg-[#f8fafc] rounded-[32px] p-8 border border-dashed border-gray-200">
                <h2 class="text-sm font-black text-gray-600 uppercase tracking-widest mb-2 flex items-center gap-2">
                    <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Bulk Import ID
                </h2>
                <p class="text-[10px] text-gray-400 mb-6 leading-relaxed">Gunakan file .xlsx atau .csv dengan header <strong class="text-gray-600">kode_asset</strong>.</p>

                <form action="{{ route('admin.id-management.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-4">
                        <div class="relative group">
                            <input type="file" name="file" accept=".xlsx, .xls, .csv" required 
                                   class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                            <div class="bg-white border border-gray-200 rounded-2xl px-4 py-3 text-center transition-all group-hover:border-blue-400">
                                <span class="text-[10px] font-bold text-gray-500 uppercase">Choose File...</span>
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-green-600 text-white font-bold py-3 rounded-2xl hover:bg-green-700 transition-all uppercase text-[9px] tracking-[0.2em]">
                        Start Import
                    </button>
                </form>
            </div>
        </div>

        {{-- RIGHT COLUMN: Database List --}}
        <div class="col-span-12 lg:col-span-7">
            <div class="bg-white rounded-[32px] border border-gray-100 shadow-sm overflow-hidden">
                <div class="p-6 bg-gray-50/50 border-b border-gray-100 flex justify-between items-center">
                    <h3 class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Registered Database</h3>
                    <span class="text-[9px] bg-blue-100 text-blue-600 px-3 py-1 rounded-full font-bold uppercase">{{ count($availableCodes) }} IDs Found</span>
                </div>
                
                <div class="p-4 space-y-3 max-h-[720px] overflow-y-auto custom-scrollbar">
                    @forelse($availableCodes as $item)
                    <div class="flex justify-between items-center bg-white border border-gray-50 p-4 rounded-2xl hover:shadow-md transition-all {{ $item->status == 'used' ? 'bg-gray-50/50' : '' }}">
                        <div class="flex flex-col text-left">
                            <span class="font-mono text-sm font-black text-gray-800 tracking-tight">{{ $item->asset_code }}</span>
                            
                            @if($item->status == 'available')
                                <span class="text-[8px] font-black uppercase text-green-500 tracking-widest mt-1 italic">Available</span>
                            @elseif($item->status == 'used')
                                <span class="text-[8px] font-black uppercase text-blue-600 tracking-widest mt-1 italic">Used (Active)</span>
                            @else
                                <span class="text-[8px] font-black uppercase text-red-500 tracking-widest mt-1 italic">Disposal</span>
                            @endif
                        </div>
                        
                        <div class="flex items-center gap-2">
                            @if($item->status != 'used')
                                <form action="{{ route('admin.id-management.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus ID ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="p-2 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </form>
                            @else
                                <div class="p-2 text-gray-200" title="ID Locked: Asset is Active">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="py-20 text-center text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3 opacity-20" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" /></svg>
                        <p class="text-[10px] font-black uppercase tracking-[0.2em] opacity-50">Pool ID Kosong</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #e2e8f0; border-radius: 10px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #cbd5e1; }
</style>
@endsection