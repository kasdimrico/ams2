<div x-show="openCodeManager" class="fixed inset-0 z-[60] overflow-y-auto" x-cloak>
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm transition-opacity" @click="openCodeManager = false"></div>

        <div class="bg-white rounded-[24px] w-full max-w-md overflow-hidden shadow-2xl z-[70] relative border border-gray-100">
            <div class="p-6 border-b border-gray-50 bg-gray-50/50 flex justify-between items-center text-left">
                <div>
                    <h2 class="text-lg font-black text-gray-900 uppercase tracking-tight">ID Asset Registry</h2>
                    <p class="text-[9px] text-gray-400 font-bold uppercase tracking-widest">Master Data Kode Unik</p>
                </div>
                <button @click="openCodeManager = false" class="text-gray-400 hover:text-gray-600 text-2xl font-light">&times;</button>
            </div>

            <div class="p-6 space-y-6 text-left">
                <form action="#" method="POST">
                    @csrf
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block">Register New ID Asset</label>
                    <div class="flex gap-2 mt-2">
                        <input type="text" name="asset_id" 
                               class="flex-1 border-gray-200 rounded-xl text-sm font-mono focus:ring-blue-500 uppercase px-4 py-2" 
                               placeholder="e.g. AST-2026-001" required>
                        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-xl font-bold text-xs hover:bg-blue-700 shadow-md">
                            SAVE
                        </button>
                    </div>
                </form>

                <hr class="border-gray-50">

                <div>
                    <label class="text-[10px] font-bold text-gray-400 uppercase tracking-widest block mb-3">Recent Available Codes</label>
                    <div class="max-h-48 overflow-y-auto space-y-2 pr-2">
                        @forelse($availableCodes as $code)
                        <div class="flex justify-between items-center bg-blue-50/30 p-3 rounded-xl border border-blue-50 transition-all">
                            <span class="font-mono text-xs font-bold text-blue-700 uppercase">{{ $code }}</span>
                            <span class="text-[8px] bg-green-500 text-white px-2 py-0.5 rounded-full font-black uppercase tracking-widest">Available</span>
                        </div>
                        @empty
                        <div class="text-center py-6 opacity-30 italic text-xs">No codes registered yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="p-4 bg-gray-50 border-t border-gray-100 text-center">
                <button @click="openCodeManager = false" class="text-[10px] font-black text-gray-400 hover:text-gray-600 uppercase tracking-widest">Close Manager</button>
            </div>
        </div>
    </div>
</div>