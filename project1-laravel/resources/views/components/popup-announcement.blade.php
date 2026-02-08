@php
    $popup = \App\Models\Announcement::where('is_active', true)->latest()->first();
@endphp

@if($popup)
<div x-data="{ open: true }" x-show="open" 
     class="fixed inset-0 z-[9999] flex items-center justify-center p-6 md:p-12 bg-[#0d1b3e]/85 backdrop-blur-md">
    
    <div @click.away="open = false" 
         class="bg-white rounded-[2rem] w-full max-w-4xl max-h-[90vh] overflow-y-auto shadow-2xl relative animate-in zoom-in duration-300 scrollbar-hide">
        
        <button @click="open = false" 
                class="absolute top-5 right-5 z-[10001] p-2 rounded-full bg-black/10 text-white hover:bg-red-500 hover:text-white transition-all backdrop-blur-md">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>

        <div class="flex flex-col items-center text-center">
            
            @if($popup->title)
            <div class="px-8 pt-10 pb-4">
                <h2 class="text-2xl md:text-3xl font-black text-[#0d1b3e] uppercase tracking-tight">
                    {{ $popup->title }}
                </h2>
            </div>
            @endif

            @if($popup->image)
            <div class="w-full flex justify-center {{ !$popup->title ? 'pt-0' : '' }}">
                @if($popup->button_link)
                    <a href="{{ $popup->button_link }}" target="_blank" class="w-full block group">
                        <img src="{{ asset('storage/' . $popup->image) }}" 
                             class="w-full h-auto max-h-[60vh] object-contain mx-auto transition duration-300 group-hover:brightness-90">
                    </a>
                @else
                    <img src="{{ asset('storage/' . $popup->image) }}" 
                         class="w-full h-auto max-h-[60vh] object-contain mx-auto">
                @endif
            </div>
            @endif

            @if($popup->message || $popup->button_link)
            <div class="p-8 md:p-10 w-full">
                @if($popup->message)
                <p class="text-gray-500 text-base md:text-lg leading-relaxed font-medium {{ $popup->button_link ? 'mb-8' : '' }}">
                    {{ $popup->message }}
                </p>
                @endif

                @if($popup->button_link)
                <div class="flex justify-center">
                    <a href="{{ $popup->button_link }}" target="_blank"
                       class="inline-flex items-center justify-center px-10 py-4 bg-[#0d1b3e] text-white rounded-xl font-bold uppercase tracking-[0.2em] text-[11px] shadow-lg hover:bg-blue-800 transition-all transform hover:-translate-y-1">
                        Pelajari Selengkapnya
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Sembunyikan scrollbar tapi tetap bisa di-scroll jika konten sangat panjang */
    .scrollbar-hide::-webkit-scrollbar { display: none; }
    .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
@endif