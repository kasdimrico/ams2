@extends('layouts.admin')

@section('title', 'Asset Catalog')

@section('admin_content')
<div x-data="{ 
    openCreate: false, 
    openEdit: false,
    activeTab: 'general',
    currentAsset: { 
        id: '', asset_id: '', item_name: '', type: '', classification: '', category: '', 
        detail_item: '', status: '', additional_information: '',
        screen: '', processor: '', ram: '', memory: '', os_type: '', serial_number: '',
        warranty_type: '', warranty_start_date: '', warranty_end_date: '', accessories: '',
        adapter_charger_serial_number: '', original_install_date: '', product_id: '',
        windows_product_key: '', office_product_key: '',
        itrf_number: '', pr_number: '', po_number: '', entitas_pemilik: '',
        organizational_unit_pemilik: '', cost_center_pemilik: '', gl_account_pemilik: '',
        kode_asset_sap: '', price_per_unit: '', admin_document_file: '', setup_date: '',
        nrp_alokasi: '', nama_alokasi: '', posisi_alokasi: '', organizational_unit_alokasi: '',
        entitas_alokasi: '', no_hp_alokasi: '', email_alokasi: '', username_ad_alokasi: '', pin_mfd_alokasi: '',
        nrp_atasan: '', nama_atasan: '', posisi_atasan: '', organizational_unit_atasan: '',
        entitas_atasan: '', no_telepon_atasan: '', email_atasan: ''
    } 
}">

    <div class="mb-8 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Asset Management</h1>
            <p class="text-gray-500 text-sm italic">Manajemen inventaris IT Hasnur Group.</p>
        </div>
        <button @click="openCreate = true; activeTab = 'general'" 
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
                        <button @click="currentAsset = {{ json_encode($asset) }}; openEdit = true; activeTab = 'general'" class="text-blue-500 hover:text-blue-700 p-2">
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

    <!-- Modal Create/Edit dengan Tabs -->
    <template x-if="openCreate || openEdit">
        <div class="fixed inset-0 z-[9999] flex items-center justify-center p-6 bg-[#0d1b3e]/80 backdrop-blur-sm" @click.away="openCreate = false; openEdit = false">
            <div class="bg-white rounded-[2.5rem] w-full max-w-4xl shadow-2xl relative overflow-hidden max-h-[90vh] flex flex-col">
                
                <!-- Header -->
                <div class="flex justify-between items-center px-10 py-8 border-b border-gray-200">
                    <h2 class="text-2xl font-black text-[#0d1b3e] uppercase">
                        <span x-show="openCreate">Add New Asset</span>
                        <span x-show="openEdit">Edit Asset</span>
                    </h2>
                    <button @click="openCreate = false; openEdit = false" class="text-gray-400 hover:text-red-500">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M6 18L18 6M6 6l12 12" stroke-width="2.5"/></svg>
                    </button>
                </div>

                <!-- Tabs Navigation -->
                <div class="flex gap-2 px-10 pt-6 border-b border-gray-200 overflow-x-auto">
                    <button @click="activeTab = 'general'" 
                            :class="activeTab === 'general' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                            class="pb-4 px-4 font-semibold text-sm whitespace-nowrap transition-colors">
                        📋 General
                    </button>
                    <button @click="activeTab = 'detail'" 
                            :class="activeTab === 'detail' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                            class="pb-4 px-4 font-semibold text-sm whitespace-nowrap transition-colors">
                        🖥️ Detail Info
                    </button>
                    <button @click="activeTab = 'admin'" 
                            :class="activeTab === 'admin' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                            class="pb-4 px-4 font-semibold text-sm whitespace-nowrap transition-colors">
                        📄 Admin Document
                    </button>
                    <button @click="activeTab = 'alokasi'" 
                            :class="activeTab === 'alokasi' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                            class="pb-4 px-4 font-semibold text-sm whitespace-nowrap transition-colors">
                        👤 Alokasi
                    </button>
                    <button @click="activeTab = 'atasan'" 
                            :class="activeTab === 'atasan' ? 'border-b-2 border-blue-600 text-blue-600' : 'text-gray-500 hover:text-gray-700'"
                            class="pb-4 px-4 font-semibold text-sm whitespace-nowrap transition-colors">
                        👔 Atasan
                    </button>
                </div>

                <!-- Form Content -->
                <div class="flex-1 overflow-y-auto px-10 py-8">
                    <form :action="openCreate ? '{{ route('admin.assets.store') }}' : 'X'" :method="openCreate ? 'POST' : 'POST'" class="space-y-6" id="assetForm">
                        @csrf
                        <template x-if="openEdit">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        <!-- TAB 1: GENERAL INFORMATION -->
                        <template x-if="activeTab === 'general'">
                            <div class="space-y-6">
                                <h3 class="text-lg font-bold text-gray-900">General Information</h3>
                                
                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Asset ID *</label>
                                        <input type="text" name="asset_id" x-model="currentAsset.asset_id" placeholder="101" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-transparent outline-none font-semibold text-sm" required>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Asset Type *</label>
                                        <select name="type" x-model="currentAsset.type" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none font-bold text-sm">
                                            <option value="Hardware">Hardware</option>
                                            <option value="Software">Software</option>
                                            <option value="Network">Network</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Classification *</label>
                                        <select name="classification" x-model="currentAsset.classification" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none font-bold text-sm">
                                            <option value="IT Asset">IT Asset</option>
                                            <option value="IT Access">IT Access</option>
                                            <option value="IT Project">IT Project</option>
                                            <option value="Other">Other</option>
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Category *</label>
                                        <input type="text" name="category" x-model="currentAsset.category" placeholder="Laptop, Printer, etc" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none font-semibold text-sm" required>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Asset Name *</label>
                                    <input type="text" name="item_name" x-model="currentAsset.item_name" placeholder="Ex: Laptop Dell Latitude" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none font-semibold text-sm" required>
                                </div>

                                <div class="grid grid-cols-2 gap-6">
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Detail Item</label>
                                        <textarea name="detail_item" x-model="currentAsset.detail_item" rows="2" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none font-medium text-sm"></textarea>
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Status</label>
                                        <select name="status" x-model="currentAsset.status" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none font-bold text-sm">
                                            <option value="Publish">Publish</option>
                                            <option value="Draft">Draft</option>
                                            <option value="Archive">Archive</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Additional Information</label>
                                    <textarea name="additional_information" x-model="currentAsset.additional_information" rows="3" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none font-medium text-sm"></textarea>
                                </div>
                            </div>
                        </template>

                        <!-- TAB 2: DETAIL INFORMATION -->
                        <template x-if="activeTab === 'detail'">
                            <div class="space-y-6">
                                <h3 class="text-lg font-bold text-gray-900">Detail Information Asset</h3>
                                
                                <div class="grid grid-cols-2 gap-6">
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Processor</label><input type="text" name="processor" x-model="currentAsset.processor" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Screen</label><input type="text" name="screen" x-model="currentAsset.screen" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">RAM</label><input type="text" name="ram" x-model="currentAsset.ram" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Memory</label><input type="text" name="memory" x-model="currentAsset.memory" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">OS Type</label><input type="text" name="os_type" x-model="currentAsset.os_type" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Serial Number</label><input type="text" name="serial_number" x-model="currentAsset.serial_number" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                </div>

                                <div class="grid grid-cols-2 gap-6">
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Warranty Type</label><input type="text" name="warranty_type" x-model="currentAsset.warranty_type" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Warranty Start Date</label><input type="date" name="warranty_start_date" x-model="currentAsset.warranty_start_date" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Warranty End Date</label><input type="date" name="warranty_end_date" x-model="currentAsset.warranty_end_date" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Original Install Date</label><input type="date" name="original_install_date" x-model="currentAsset.original_install_date" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                </div>

                                <div class="grid grid-cols-2 gap-6">
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Adapter Charger SN</label><input type="text" name="adapter_charger_serial_number" x-model="currentAsset.adapter_charger_serial_number" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Product ID</label><input type="text" name="product_id" x-model="currentAsset.product_id" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Windows Product Key</label><input type="text" name="windows_product_key" x-model="currentAsset.windows_product_key" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Office Product Key</label><input type="text" name="office_product_key" x-model="currentAsset.office_product_key" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Accessories</label>
                                    <textarea name="accessories" x-model="currentAsset.accessories" rows="3" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></textarea>
                                </div>
                            </div>
                        </template>

                        <!-- TAB 3: ADMINISTRATIVE DOCUMENT -->
                        <template x-if="activeTab === 'admin'">
                            <div class="space-y-6">
                                <h3 class="text-lg font-bold text-gray-900">Administrative Document</h3>
                                
                                <div class="grid grid-cols-2 gap-6">
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">ITRF Number</label><input type="text" name="itrf_number" x-model="currentAsset.itrf_number" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">PR Number</label><input type="text" name="pr_number" x-model="currentAsset.pr_number" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">PO Number</label><input type="text" name="po_number" x-model="currentAsset.po_number" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Kode Asset (SAP)</label><input type="text" name="kode_asset_sap" x-model="currentAsset.kode_asset_sap" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                </div>

                                <div class="grid grid-cols-2 gap-6">
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Entitas Pemilik</label><input type="text" name="entitas_pemilik" x-model="currentAsset.entitas_pemilik" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Organizational Unit</label><input type="text" name="organizational_unit_pemilik" x-model="currentAsset.organizational_unit_pemilik" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Cost Center</label><input type="text" name="cost_center_pemilik" x-model="currentAsset.cost_center_pemilik" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">GL Account</label><input type="text" name="gl_account_pemilik" x-model="currentAsset.gl_account_pemilik" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                </div>

                                <div class="grid grid-cols-2 gap-6">
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Price / Unit</label><input type="number" name="price_per_unit" x-model="currentAsset.price_per_unit" step="0.01" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Setup Date</label><input type="date" name="setup_date" x-model="currentAsset.setup_date" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Admin Document File</label>
                                    <input type="text" name="admin_document_file" x-model="currentAsset.admin_document_file" placeholder="File name or path" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm">
                                </div>
                            </div>
                        </template>

                        <!-- TAB 4: IDENTITAS ALOKASI -->
                        <template x-if="activeTab === 'alokasi'">
                            <div class="space-y-6">
                                <h3 class="text-lg font-bold text-gray-900">Identitas Alokasi</h3>
                                
                                <div class="grid grid-cols-2 gap-6">
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">NRP Alokasi</label><input type="text" name="nrp_alokasi" x-model="currentAsset.nrp_alokasi" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Nama Alokasi</label><input type="text" name="nama_alokasi" x-model="currentAsset.nama_alokasi" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Posisi Alokasi</label><input type="text" name="posisi_alokasi" x-model="currentAsset.posisi_alokasi" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Organizational Unit</label><input type="text" name="organizational_unit_alokasi" x-model="currentAsset.organizational_unit_alokasi" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                </div>

                                <div class="grid grid-cols-2 gap-6">
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Entitas Alokasi</label><input type="text" name="entitas_alokasi" x-model="currentAsset.entitas_alokasi" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">No HP Alokasi</label><input type="text" name="no_hp_alokasi" x-model="currentAsset.no_hp_alokasi" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Email Alokasi</label><input type="email" name="email_alokasi" x-model="currentAsset.email_alokasi" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Username AD</label><input type="text" name="username_ad_alokasi" x-model="currentAsset.username_ad_alokasi" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">PIN MFD</label>
                                    <input type="text" name="pin_mfd_alokasi" x-model="currentAsset.pin_mfd_alokasi" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm">
                                </div>
                            </div>
                        </template>

                        <!-- TAB 5: DATA ATASAN -->
                        <template x-if="activeTab === 'atasan'">
                            <div class="space-y-6">
                                <h3 class="text-lg font-bold text-gray-900">Data Atasan</h3>
                                
                                <div class="grid grid-cols-2 gap-6">
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">NRP Atasan</label><input type="text" name="nrp_atasan" x-model="currentAsset.nrp_atasan" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Nama Atasan</label><input type="text" name="nama_atasan" x-model="currentAsset.nama_atasan" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Posisi Atasan</label><input type="text" name="posisi_atasan" x-model="currentAsset.posisi_atasan" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Organizational Unit</label><input type="text" name="organizational_unit_atasan" x-model="currentAsset.organizational_unit_atasan" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                </div>

                                <div class="grid grid-cols-2 gap-6">
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Entitas Atasan</label><input type="text" name="entitas_atasan" x-model="currentAsset.entitas_atasan" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                    <div><label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">No Telepon</label><input type="text" name="no_telepon_atasan" x-model="currentAsset.no_telepon_atasan" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm"></div>
                                </div>

                                <div>
                                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2">Email Atasan</label>
                                    <input type="email" name="email_atasan" x-model="currentAsset.email_atasan" class="w-full px-5 py-3 rounded-lg bg-gray-50 border border-gray-200 outline-none text-sm">
                                </div>
                            </div>
                        </template>
                    </form>
                </div>

                <!-- footer -->
                <div class="border-t border-gray-200 px-10 py-6 bg-gray-50 flex justify-end gap-3">
                    <button @click="openCreate = false; openEdit = false" class="px-6 py-3 bg-gray-200 text-gray-700 rounded-lg font-semibold hover:bg-gray-300 transition-colors">
                        Cancel
                    </button>
                    <button type="submit" form="assetForm" :onclick="openCreate ? 'this.form.method=`POST`; this.form.action=`{{ route('admin.assets.store') }}`' : 'this.form.method=`POST`; this.form.action=`{{ url('admin/assets') }}/` + currentAsset.id; this.form._method.value=`PUT`'" class="px-6 py-3 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors">
                        <span x-show="openCreate">Save Asset</span>
                        <span x-show="openEdit">Update Asset</span>
                    </button>
                </div>
            </div>
        </div>
    </template>
</div>

<style>
    [x-cloak] { display: none !important; }
</style>
@endsection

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