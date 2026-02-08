<div x-show="openCreate" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm" @click="openCreate = false"></div>
        <div class="bg-white rounded-[32px] w-full max-w-5xl overflow-hidden shadow-2xl z-50 relative border border-gray-100">
            <form action="{{ route('admin.list-asset.store') }}" method="POST" class="flex flex-col h-[85vh]">
                @csrf
                <div class="p-6 border-b border-gray-50 flex justify-between items-center bg-gray-50/50 text-left">
                    <h2 class="text-xl font-black text-gray-900 uppercase tracking-tight">Input Physical Asset</h2>
                    <button type="button" @click="openCreate = false" class="text-gray-400 hover:text-red-500 text-3xl">&times;</button>
                </div>

                <div class="p-8 overflow-y-auto flex-1 grid grid-cols-2 gap-10 text-left">
                    <div class="space-y-6">
                        <div>
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Asset ID (From Registry)</label>
                            <select name="asset_id" required class="w-full mt-1.5 border-gray-200 rounded-xl font-bold text-blue-600 text-sm">
                                <option value="">-- Select Registered ID --</option>
                                @foreach($availableCodes as $code)
                                    <option value="{{ $code->asset_code }}">{{ $code->asset_code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-bold text-gray-400 uppercase">Item Catalog</label>
                            <select @change="onCatalogSelected($event.target.value)" name="catalog_id" required class="w-full mt-1.5 border-gray-200 rounded-xl text-sm">
                                <option value="">-- Choose from Catalog --</option>
                                @foreach($catalogItems as $item)
                                    <option value="{{ $item->id }}">{{ $item->item_name }} ({{ $item->brand }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Serial Number</label>
                                <input type="text" name="serial_number" required class="w-full mt-1.5 border-gray-200 rounded-xl text-sm uppercase">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-400 uppercase">Condition</label>
                                <select name="condition" class="w-full mt-1.5 border-gray-200 rounded-xl text-sm">
                                    <option value="Good">Good</option>
                                    <option value="Used">Used</option>
                                    <option value="Broken">Broken</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div x-show="assetType === 'Hardware'">
                            <h3 class="font-black text-green-600 text-xs uppercase mb-4 border-b pb-2">Hardware Specs</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <input type="text" name="spec_processor" class="col-span-2 border-gray-200 rounded-xl text-sm" placeholder="Processor">
                                <input type="text" name="spec_ram" class="border-gray-200 rounded-xl text-sm" placeholder="RAM">
                                <input type="text" name="spec_storage" class="border-gray-200 rounded-xl text-sm" placeholder="Storage">
                            </div>
                        </div>
                        <div x-show="assetType !== 'Hardware'" class="border-2 border-dashed border-gray-100 rounded-[32px] py-20 text-center opacity-40">
                            <p class="text-[10px] font-bold uppercase text-gray-400">Pilih Hardware untuk Spesifikasi</p>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-gray-50 border-t border-gray-100 flex justify-end gap-3">
                    <button type="button" @click="openCreate = false" class="px-6 py-2.5 font-bold text-sm text-gray-500 uppercase">Cancel</button>
                    <button type="submit" class="px-10 py-2.5 bg-blue-600 text-white rounded-xl font-bold text-sm uppercase tracking-widest">Save Asset</button>
                </div>
            </form>
        </div>
    </div>
</div>