<div class="flex justify-between items-center mb-8 text-left">
    <div>
        <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Asset Catalog</h1>
        <p class="text-gray-500 text-sm">Mapping kategori aset berdasarkan Jabatan & Departemen.</p>
    </div>
    <div class="flex gap-2 items-center">
        <form action="{{ route('admin.catalog.import') }}" method="POST" enctype="multipart/form-data" class="flex items-center gap-2">
            @csrf
            <input type="file" name="excel_file" accept=".xlsx,.xls" class="block w-36 text-xs text-gray-500 file:mr-2 file:py-1 file:px-2 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
            <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-full font-bold text-xs shadow hover:bg-green-700 transition-all">Import Excel</button>
        </form>
        <button @click="openCreate = true; currentAsset = { level_jabatan: [], job_function: [] }" 
                class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg hover:bg-blue-700 transition-all flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            Create Catalog Item
        </button>
    </div>
</div>

<div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm text-left">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-100">
                    <th class="p-4 text-[10px] font-bold text-gray-400 uppercase tracking-wider text-center">ID</th>
                    <th class="p-4 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Tipe</th>
                    <th class="p-4 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Klasifikasi</th>
                    <th class="p-4 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Kategori</th>
                    <th class="p-4 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Nama Item</th>
                    <th class="p-4 text-[10px] font-bold text-gray-400 uppercase tracking-wider">Detail</th>
                    <th class="p-4 text-[10px] font-bold text-gray-400 uppercase tracking-wider text-right">Est. Harga</th>
                    <th class="p-4 text-[10px] font-bold text-gray-400 uppercase tracking-wider text-center">Status</th>
                    <th class="p-4 text-[10px] font-bold text-gray-400 uppercase tracking-wider text-center">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm">
                @forelse($assets as $asset)
                <tr class="hover:bg-gray-50/50 transition-colors">
                    <td class="p-4 font-bold text-blue-600 text-center text-xs bg-blue-50/30">{{ $asset->asset_id }}</td>
                    <td class="p-4">
                        <span class="font-medium text-gray-700">{{ $asset->type }}</span>
                    </td>
                    <td class="p-4 text-gray-600">{{ $asset->classification }}</td>
                    <td class="p-4">
                        <span class="px-2 py-1 bg-gray-100 text-gray-600 rounded-md text-[10px] font-bold italic">{{ $asset->category }}</span>
                    </td>
                    <td class="p-4">
                        <div class="font-bold text-gray-900">{{ $asset->item_name }}</div>
                    </td>
                    <td class="p-4 text-gray-500 max-w-[200px] truncate italic text-xs">
                        {{ $asset->detail_item ?? '-' }}
                    </td>
                    <td class="p-4 text-right font-bold text-gray-900">
                        Rp {{ number_format($asset->price_estimate, 0, ',', '.') }}
                    </td>
                    <td class="p-4 text-center">
                        <span class="px-3 py-1 rounded-full text-[10px] font-black tracking-widest uppercase {{ $asset->status == 'Publish' ? 'bg-green-100 text-green-700 border border-green-200' : 'bg-amber-100 text-amber-700 border border-amber-200' }}">
                            {{ $asset->status }}
                        </span>
                    </td>
                    <td class="p-4 text-center">
                        <div class="flex justify-center gap-2">
                            <button @click="editItem({{ json_encode($asset) }})" 
                                    class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-all" title="Edit Item">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            
                            <form action="{{ route('admin.catalog.destroy', $asset->id) }}" method="POST" onsubmit="return confirm('Hapus item ini dari katalog?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-all" title="Delete Item">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="p-20 text-center">
                        <div class="flex flex-col items-center justify-center opacity-30">
                            <svg class="w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                            <p class="font-bold">Katalog Masih Kosong</p>
                            <p class="text-xs">Klik tombol Create untuk menambah aset pertama Anda.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>