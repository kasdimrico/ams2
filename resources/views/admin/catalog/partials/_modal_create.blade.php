<div x-show="openCreate" class="fixed inset-0 z-[99] flex items-center justify-center bg-black/50 backdrop-blur-sm p-4" x-cloak>
    <div @click.away="openCreate = false" class="bg-white rounded-[2.5rem] w-full max-w-3xl max-h-[90vh] overflow-y-auto p-10 text-left shadow-2xl">
        <h2 class="text-2xl font-black text-gray-900 mb-8 tracking-tight">Create Catalog Item</h2>


        <form action="{{ route('admin.catalog.store') }}" method="POST" class="space-y-6">
            @csrf
            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">Asset ID</label>
                    <select name="asset_id" class="w-full p-4 bg-gray-50 rounded-2xl ring-1 ring-gray-200 outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="" disabled selected>Pilih ID</option>
                        <template x-for="id in availableIds" :key="id">
                            <option :value="id" x-text="id"></option>
                        </template>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">Asset Type</label>
                    <select name="type" class="w-full p-4 bg-gray-50 rounded-2xl ring-1 ring-gray-200 outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="" disabled selected>Pilih Tipe</option>
                        <template x-for="t in types" :key="t">
                            <option :value="t" x-text="t"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">Klasifikasi</label>
                    <select name="classification" class="w-full p-4 bg-gray-50 rounded-2xl ring-1 ring-gray-200 outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="" disabled selected>Pilih Klasifikasi</option>
                        <template x-for="cl in classifications" :key="cl">
                            <option :value="cl" x-text="cl"></option>
                        </template>
                    </select>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">Kategori</label>
                    <select name="category" class="w-full p-4 bg-gray-50 rounded-2xl ring-1 ring-gray-200 outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="" disabled selected>Pilih Kategori</option>
                        <template x-for="cat in categories" :key="cat">
                            <option :value="cat" x-text="cat"></option>
                        </template>
                    </select>
                </div>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">Nama Item</label>
                <input type="text" name="item_name" placeholder="Nama Lengkap Item" class="w-full p-4 bg-gray-50 rounded-2xl ring-1 ring-gray-200" required>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">Detail Spesifikasi</label>
                <textarea name="detail_item" placeholder="RAM, Storage, Processor..." class="w-full p-4 bg-gray-50 rounded-2xl ring-1 ring-gray-200 h-28"></textarea>
            </div>

            <div class="space-y-1">
                <label class="text-[10px] font-bold text-gray-400 uppercase ml-1">Deskripsi</label>
                <textarea name="description" placeholder="Deskripsi tambahan..." class="w-full p-4 bg-gray-50 rounded-2xl ring-1 ring-gray-200 h-24"></textarea>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <input type="text" name="warranty" placeholder="Warranty" class="p-4 bg-gray-50 rounded-2xl ring-1 ring-gray-200">
                <input type="number" name="price_estimate" placeholder="Est Harga" class="p-4 bg-gray-50 rounded-2xl ring-1 ring-gray-200 font-bold text-blue-600">
            </div>

            <div class="grid grid-cols-2 gap-6 pt-4 border-t border-gray-100">
                <div class="relative" x-data="{ open: false }">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Related Jabatan</label>
                    <div @click="open = !open" class="min-h-[55px] p-2 bg-gray-50 rounded-2xl ring-1 ring-gray-200 cursor-pointer flex flex-wrap gap-2 items-center">
                        <template x-if="currentAsset.level_jabatan.length === 0">
                            <span class="text-gray-400 text-sm ml-2">Pilih Jabatan...</span>
                        </template>
                        <template x-for="lvl in currentAsset.level_jabatan" :key="lvl">
                            <span class="bg-gray-900 text-white px-3 py-1.5 rounded-xl text-[11px] font-bold flex items-center gap-2">
                                <span x-text="lvl"></span>
                                <span @click.stop="toggleSelection(currentAsset.level_jabatan, lvl)" class="text-gray-400 hover:text-white">×</span>
                            </span>
                        </template>
                    </div>
                    <div x-show="open" @click.away="open = false" class="absolute z-10 w-full mt-2 bg-white border border-gray-100 rounded-2xl shadow-2xl max-h-56 overflow-y-auto p-2">
                        <template x-for="lvl in levels" :key="lvl">
                            <div @click="toggleSelection(currentAsset.level_jabatan, lvl)" 
                                 :class="currentAsset.level_jabatan.includes(lvl) ? 'bg-blue-600 text-white' : 'hover:bg-gray-50 text-gray-700'"
                                 class="p-3 rounded-xl cursor-pointer text-sm mb-1 font-medium transition-all" x-text="lvl"></div>
                        </template>
                    </div>
                    <template x-for="lvl in currentAsset.level_jabatan">
                        <input type="hidden" name="level_jabatan[]" :value="lvl">
                    </template>
                </div>

                <div class="relative" x-data="{ open: false }">
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Related Job Function</label>
                    <div @click="open = !open" class="min-h-[55px] p-2 bg-gray-50 rounded-2xl ring-1 ring-gray-200 cursor-pointer flex flex-wrap gap-2 items-center">
                        <template x-if="currentAsset.job_function.length === 0">
                            <span class="text-gray-400 text-sm ml-2">Pilih Job Function...</span>
                        </template>
                        <template x-for="job in currentAsset.job_function" :key="job">
                            <span class="bg-blue-600 text-white px-3 py-1.5 rounded-xl text-[11px] font-bold flex items-center gap-2">
                                <span x-text="job"></span>
                                <span @click.stop="toggleSelection(currentAsset.job_function, job)" class="text-blue-200 hover:text-white">×</span>
                            </span>
                        </template>
                    </div>
                    <div x-show="open" @click.away="open = false" class="absolute z-10 w-full mt-2 bg-white border border-gray-100 rounded-2xl shadow-2xl max-h-56 overflow-y-auto p-2">
                        <template x-for="job in jobFunctions" :key="job">
                            <div @click="toggleSelection(currentAsset.job_function, job)" 
                                 :class="currentAsset.job_function.includes(job) ? 'bg-blue-600 text-white' : 'hover:bg-gray-50 text-gray-700'"
                                 class="p-3 rounded-xl cursor-pointer text-sm mb-1 font-medium transition-all" x-text="job"></div>
                        </template>
                    </div>
                    <template x-for="job in currentAsset.job_function">
                        <input type="hidden" name="job_function[]" :value="job">
                    </template>
                </div>
            </div>

            <div class="pt-8 flex gap-4">
                <button type="submit" name="status" value="Publish" class="flex-1 py-5 bg-blue-600 text-white rounded-2xl font-bold uppercase text-xs shadow-xl">Publish Item</button>
                <button type="button" @click="openCreate = false" class="px-10 py-5 bg-gray-100 text-gray-400 rounded-2xl font-bold uppercase text-xs">Cancel</button>
            </div>
        </form>
    </div>
</div>