<div x-show="openEdit" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" @click="openEdit = false"></div>

        <div class="bg-white rounded-3xl shadow-2xl w-full max-w-2xl overflow-hidden border border-gray-100 relative z-10">
            <div class="px-8 py-6 bg-blue-600 flex justify-between items-center text-white">
                <div>
                    <h3 class="text-xl font-bold">Edit Asset Information</h3>
                    <p class="text-xs opacity-80" x-text="'Updating: ' + editData.asset_id"></p>
                </div>
                <button @click="openEdit = false" class="text-2xl">&times;</button>
            </div>

            <form :action="'/admin/list-asset/' + editData.id" method="POST" class="p-8">
                @csrf
                @method('PUT')

                {{-- Tabs/Steps khusus Edit --}}
                <div class="flex gap-4 mb-6 border-b border-gray-100 pb-4">
                    <button type="button" @click="editStep = 1" :class="editStep === 1 ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-400'" class="pb-2 font-bold text-sm">1. Basic Info</button>
                    <button type="button" @click="editStep = 2" :class="editStep === 2 ? 'text-blue-600 border-b-2 border-blue-600' : 'text-gray-400'" class="pb-2 font-bold text-sm">2. Physical Detail</button>
                </div>

                {{-- STEP 1: Basic Info --}}
                <div x-show="editStep === 1" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-gray-400 uppercase">Asset ID</label>
                            <input type="text" name="asset_code" x-model="editData.asset_id" readonly class="w-full px-4 py-3 bg-gray-100 border border-gray-200 rounded-xl text-sm font-mono text-gray-500 cursor-not-allowed">
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-gray-400 uppercase">Category</label>
                            <select name="category" x-model="editData.category" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none">
                                <option value="Laptop">Laptop</option>
                                <option value="Desktop/PC">Desktop/PC</option>
                                <option value="Monitor">Monitor</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-gray-400 uppercase">Item Name</label>
                        <input type="text" name="item_name" x-model="editData.item_name" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-gray-400 uppercase">Description</label>
                        <textarea name="description" x-model="editData.description" rows="3" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm outline-none"></textarea>
                    </div>
                </div>

                {{-- STEP 2: Physical Detail --}}
                <div x-show="editStep === 2" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1" x-show="editData.category !== 'Desktop/PC'">
                            <label class="text-xs font-bold text-gray-400 uppercase">Screen Size</label>
                            <input type="text" name="screen_size" x-model="editData.screen_size" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm">
                        </div>
                        <div class="space-y-1" x-show="editData.category !== 'Monitor'">
                            <label class="text-xs font-bold text-gray-400 uppercase">Processor</label>
                            <input type="text" name="processor" x-model="editData.processor" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4" x-show="editData.category !== 'Monitor'">
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-gray-400 uppercase">RAM</label>
                            <input type="text" name="ram" x-model="editData.ram" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm">
                        </div>
                        <div class="space-y-1">
                            <label class="text-xs font-bold text-gray-400 uppercase">Storage</label>
                            <input type="text" name="storage" x-model="editData.storage" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm">
                        </div>
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-bold text-gray-400 uppercase">Serial Number</label>
                        <input type="text" name="serial_number" x-model="editData.serial_number" class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-xl text-sm">
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-gray-50 flex justify-between gap-3">
                    <button type="button" @click="openEdit = false" class="px-6 py-3 text-sm font-bold text-gray-400 hover:text-gray-600">Cancel</button>
                    <div class="flex gap-2">
                        <button type="button" x-show="editStep === 2" @click="editStep = 1" class="px-6 py-3 bg-gray-100 text-gray-600 rounded-xl font-bold text-sm">Back</button>
                        <button type="button" x-show="editStep === 1" @click="editStep = 2" class="px-6 py-3 bg-blue-600 text-white rounded-xl font-bold text-sm">Next Detail</button>
                        <button type="submit" x-show="editStep === 2" class="px-10 py-3 bg-green-600 text-white rounded-xl font-bold text-sm shadow-lg shadow-green-200">Update Changes</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>