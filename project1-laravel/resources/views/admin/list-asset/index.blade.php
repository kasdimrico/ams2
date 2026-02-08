@extends('layouts.admin')
@section('title', 'Asset Inventory List')

@section('admin_content')
<div x-data="assetManager()">
    <div class="flex justify-between items-center mb-8 text-left">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Asset Inventory</h1>
            <p class="text-gray-500 text-sm">Manajemen fisik aset perusahaan.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.id-management') }}" class="bg-gray-100 text-gray-700 px-6 py-3 rounded-xl font-bold text-sm hover:bg-gray-200 transition-all border border-gray-200">
                Registry ID Asset
            </a>
            <button @click="openCreate = true" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg hover:bg-blue-700 flex items-center gap-2">
                Add New Asset
            </button>
            
        </div>
    </div>

    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
        <table class="w-full text-left border-collapse">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="p-4 text-xs font-bold text-gray-500 uppercase">Asset ID</th>
                    <th class="p-4 text-xs font-bold text-gray-500 uppercase">Item Name</th>
                    <th class="p-4 text-xs font-bold text-gray-500 uppercase">S/N</th>
                    <th class="p-4 text-xs font-bold text-gray-500 uppercase text-center">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50 text-sm">
                @forelse($assets as $asset)
                <tr>
                    <td class="p-4"><span class="font-black text-blue-600 px-3 py-1 bg-blue-50 rounded-lg">{{ $asset->asset_id }}</span></td>
                    <td class="p-4"><strong>{{ $asset->catalog->item_name ?? 'N/A' }}</strong></td>
                    <td class="p-4 font-mono text-xs">{{ $asset->serial_number }}</td>
                    <td class="p-4 text-center"><span class="px-3 py-1 rounded-full bg-green-100 text-green-600 text-[10px] font-black uppercase">{{ $asset->condition }}</span></td>
                </tr>
                @empty
                <tr><td colspan="4" class="p-20 text-center text-gray-400 font-bold uppercase">Inventory Kosong</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- MEMANGGIL FILE DENGAN UNDERSCORE --}}
    @include('admin.list-asset._modal_create')
</div>

<script>
function assetManager() {
    return {
        openCreate: false,
        assetType: '',
        catalogItems: @json($catalogItems),
        onCatalogSelected(id) {
            const selected = this.catalogItems.find(item => item.id == id);
            this.assetType = selected ? selected.type : '';
        }
    }
}
</script>
@endsection