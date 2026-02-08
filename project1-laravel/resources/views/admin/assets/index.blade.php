@extends('layouts.admin')

@section('title', 'Asset Catalog')

@section('admin_content')
<div x-data="{ 
    openCreate: false, 
    openEdit: false, 
    currentAsset: { id: '', asset_id: '', item_name: '', type: '', classification: '', category: '', detail_item: '', status: '' } 
}">

    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Asset Catalog</h1>
            <p class="text-gray-500 text-sm italic">Manajemen inventaris IT Hasnur Group.</p>
        </div>
        <button @click="openCreate = true" 
                class="px-6 py-3 bg-[#0d1b3e] text-white rounded-2xl font-bold text-xs uppercase tracking-widest shadow-lg hover:bg-blue-800 transition-all transform hover:-translate-y-1">
            + Tambah Asset
        </button>
    </div>

    @if(session('success'))
    <div class="mb-6 p-4 bg-green-50 border border-green-100 text-green-700 rounded-2xl flex items-center gap-3">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
        <span class="text-sm font-bold">{{ session('success') }}</span>
    </div>
    @endif

    <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 text-[10px] font-bold uppercase tracking-widest text-gray-400">
                <tr>
                    <th class="px-8 py-4">ID Asset</th>
                    <th class="px-8 py-4">Nama Item</th>
                    <th class="px-8 py-4">Tipe / Kategori</th>
                    <th class="px-8 py-4">Klasifikasi</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm">
                @forelse($assets as $asset)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="px-8 py-5 font-bold text-[#0d1b3e]">#{{ $asset->asset_id }}</td>
                    <td class="px-8 py-5 font-semibold text-gray-700">{{ $asset->item_name }}</td>
                    <td class="px-8 py-5">
                        <span class="block font-bold text-gray-800">{{ $asset->type }}</span>
                        <span class="text-[10px] text-gray-400 uppercase">{{ $asset->category }}</span>
                    </td>
                    <td class="px-8 py-5 text-gray-500 text-xs">{{ $asset->classification }}</td>
                    <td class="px-8 py-5">
                        <span class="px-3 py-1 rounded-lg text-[9px] font-black uppercase border 
                            {{ $asset->status == 'Publish' ? 'bg-green-50 text-green-600 border-green-100' : 'bg-yellow-50 text-yellow-600 border-yellow-100' }}">
                            {{ $asset->status }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-right space-x-2">
                        <button @click="currentAsset = {{ json_encode($asset) }}; openEdit = true" class="text-blue-500 hover:text-blue-700 p-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2"/></svg>
                        </button>
                        
                        <form action="{{ route('admin.assets.destroy', $asset->id) }}" method="POST" class="inline" onsubmit="return confirm('Hapus asset ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-gray-300 hover:text-red-500 p-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2"/></svg>
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-20 text-center text-gray-400 italic">Belum ada data asset.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div x-show="openCreate" class="fixed inset-0 z-[9999] flex items-center justify-center p-6 bg-[#0d1b3e]/80 backdrop-blur-sm" x-cloak x-transition>
        <div @click.away="openCreate = false" class="bg-white rounded-[2.5rem] w-full max-w-2xl p-10 shadow-2xl relative overflow-y-auto max-h-[90vh]">
            <h2 class="text-2xl font-black text-[#0d1b3e] uppercase mb-8">Add New Asset</h2>
            <form action="{{ route('admin.assets.store') }}" method="POST" class="grid grid-cols-2 gap-6 text-left">
                @csrf
                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Asset ID</label>
                    <input type="text" name="asset_id" placeholder="101" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all font-semibold text-sm" required>
                </div>
                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Asset Type</label>
                    <select name="type" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent outline-none font-bold text-xs cursor-pointer">
                        <option value="Hardware">Hardware</option>
                        <option value="Software">Software</option>
                        <option value="Network">Network</option>
                    </select>
                </div>
                <div class="col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Item Name</label>
                    <input type="text" name="item_name" placeholder="Ex: Laptop Dell Latitude" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all font-semibold text-sm" required>
                </div>
                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Classification</label>
                    <select name="classification" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent outline-none font-bold text-xs cursor-pointer">
                        <option value="IT Asset">IT Asset</option>
                        <option value="IT Access">IT Access</option>
                        <option value="IT Project">IT Project</option>
                        <option value="Other">Other</option>
                    </select>
                </div>
                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Category Item</label>
                    <input type="text" name="category" placeholder="Ex: Printer" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent outline-none font-semibold text-sm" required>
                </div>
                <div class="col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Detail Item</label>
                    <textarea name="detail_item" rows="3" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent outline-none font-medium text-sm"></textarea>
                </div>
                <div class="col-span-2 flex gap-4 mt-4">
                    <select name="status" class="w-1/3 px-5 py-4 rounded-2xl bg-gray-100 border-none font-bold text-xs cursor-pointer">
                        <option value="Publish">Publish</option>
                        <option value="Draft" selected>Draft</option>
                        <option value="Archive">Archive</option>
                    </select>
                    <button type="submit" class="flex-1 py-4 bg-[#0d1b3e] text-white rounded-2xl font-bold uppercase tracking-widest text-xs shadow-xl hover:bg-blue-800 transition-all">
                        Save Asset
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="openEdit" class="fixed inset-0 z-[9999] flex items-center justify-center p-6 bg-[#0d1b3e]/80 backdrop-blur-sm" x-cloak x-transition>
        <div @click.away="openEdit = false" class="bg-white rounded-[2.5rem] w-full max-w-2xl p-10 shadow-2xl relative overflow-y-auto max-h-[90vh]">
            <div class="flex justify-between items-center mb-8">
                <h2 class="text-2xl font-black text-[#0d1b3e] uppercase">Edit Asset</h2>
                <button @click="openEdit = false" class="text-gray-400 hover:text-red-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5"/></svg>
                </button>
            </div>

            <form :action="'{{ url('admin/assets') }}/' + currentAsset.id" method="POST" class="grid grid-cols-2 gap-6 text-left">
                @csrf
                @method('PUT')
                
                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Asset ID</label>
                    <input type="text" name="asset_id" x-model="currentAsset.asset_id" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 outline-none font-semibold text-sm" required>
                </div>

                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Asset Type</label>
                    <select name="type" x-model="currentAsset.type" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent outline-none font-bold text-xs">
                        <option value="Hardware">Hardware</option>
                        <option value="Software">Software</option>
                        <option value="Network">Network</option>
                    </select>
                </div>

                <div class="col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Item Name</label>
                    <input type="text" name="item_name" x-model="currentAsset.item_name" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 outline-none font-semibold text-sm" required>
                </div>

                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Classification</label>
                    <select name="classification" x-model="currentAsset.classification" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent outline-none font-bold text-xs">
                        <option value="IT Asset">IT Asset</option>
                        <option value="IT Access">IT Access</option>
                        <option value="IT Project">IT Project</option>
                        <option value="Other">Other</option>
                    </select>
                </div>

                <div class="col-span-1">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Category Item</label>
                    <input type="text" name="category" x-model="currentAsset.category" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent font-semibold text-sm" required>
                </div>

                <div class="col-span-2">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Detail Item</label>
                    <textarea name="detail_item" x-model="currentAsset.detail_item" rows="3" class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent outline-none font-medium text-sm"></textarea>
                </div>

                <div class="col-span-2 flex gap-4 mt-4">
                    <select name="status" x-model="currentAsset.status" class="w-1/3 px-5 py-4 rounded-2xl bg-gray-100 border-none font-bold text-xs">
                        <option value="Publish">Publish</option>
                        <option value="Draft">Draft</option>
                        <option value="Archive">Archive</option>
                    </select>
                    <button type="submit" class="flex-1 py-4 bg-blue-600 text-white rounded-2xl font-bold uppercase tracking-widest text-xs shadow-xl hover:bg-blue-700 transition-all">
                        Update Asset
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection