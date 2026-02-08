@extends('layouts.admin')

@section('title', 'Management Pop Up')

@section('admin_content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Pop Up Management</h1>
    <p class="text-gray-500 text-sm italic">Atur pengumuman interaktif portal MIST.</p>
</div>

@if(session('success'))
<div class="mb-6 p-4 bg-green-50 border border-green-100 text-green-700 rounded-2xl flex items-center gap-3 animate-in fade-in duration-500">
    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
    <span class="text-sm font-bold">{{ session('success') }}</span>
</div>
@endif

@if($errors->any())
<div class="mb-6 p-4 bg-red-50 border border-red-100 text-red-700 rounded-2xl">
    <div class="flex items-center gap-3 mb-2">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        <span class="text-sm font-black uppercase">Gagal Mengirim:</span>
    </div>
    <ul class="list-disc list-inside text-xs font-medium space-y-1">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
    <div class="lg:col-span-1">
        <div class="bg-white p-8 rounded-[2.5rem] border border-gray-100 shadow-sm sticky top-24">
            <h3 class="text-xs font-black text-gray-400 mb-6 uppercase tracking-[0.2em]">Announcement Editor</h3>
            
            <form action="{{ route('admin.popup.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf 
                
                {{-- Judul (Optional) --}}
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Pop Up Title (Optional)</label>
                    <input type="text" name="title" value="{{ old('title') }}" placeholder="Judul Pengumuman" 
                        class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all font-semibold text-sm text-gray-800">
                </div>

                {{-- Pesan (Optional) --}}
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Message Content (Optional)</label>
                    <textarea name="message" rows="4" placeholder="Deskripsi pengumuman..." 
                        class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all font-medium text-sm text-gray-600">{{ old('message') }}</textarea>
                </div>

                {{-- Gambar (Sangat Disarankan) --}}
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Banner Image</label>
                    <div class="relative group">
                        <input type="file" name="image" 
                            class="w-full text-xs text-gray-400 file:mr-4 file:py-3 file:px-6 file:rounded-2xl file:border-0 file:text-xs file:font-bold file:bg-[#0d1b3e] file:text-white hover:file:bg-blue-800 cursor-pointer bg-gray-50 rounded-2xl border border-dashed border-gray-200 p-2">
                    </div>
                    <p class="text-[9px] text-gray-400 mt-2 ml-1 italic">*Format: JPG, PNG, JPEG (Max 5MB)</p>
                </div>

                {{-- Button Link --}}
                <div>
                    <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Button Link (URL)</label>
                    <input type="url" name="button_link" value="{{ old('button_link') }}" placeholder="https://hasnurgroup.com" 
                        class="w-full px-5 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all font-medium text-sm text-gray-800">
                    <p class="text-[9px] text-gray-400 mt-1 ml-1 italic">*Jika diisi, gambar & tombol akan otomatis memiliki link.</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Target Page</label>
                        <select name="target_page" 
                            class="w-full px-4 py-4 rounded-2xl bg-gray-50 border border-transparent focus:bg-white focus:border-blue-500 outline-none transition-all font-bold text-xs text-gray-700 cursor-pointer">
                            <option value="homepage">Homepage</option>
                            <option value="login">Login Page</option>
                            <option value="all">Semua Halaman</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-gray-400 uppercase mb-2 ml-1">Expires At</label>
                        <input type="datetime-local" name="end_at" class="w-full px-4 py-4 rounded-2xl bg-gray-50 border border-transparent focus:ring-blue-500 text-xs font-bold text-gray-700">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-4 bg-[#0d1b3e] text-white rounded-2xl font-bold shadow-xl shadow-blue-900/10 hover:bg-blue-800 transition-all uppercase tracking-widest text-[10px]">
                        Publish Announcement
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white rounded-[2.5rem] border border-gray-100 shadow-sm overflow-hidden min-h-[500px]">
            <div class="px-8 py-6 bg-gray-50/50 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-xs font-black text-gray-400 uppercase tracking-[0.2em]">Active History</h3>
                <span class="text-[10px] font-bold text-blue-500 bg-blue-50 px-3 py-1 rounded-full uppercase">Only 1 Active</span>
            </div>
            <table class="w-full">
                <thead class="bg-gray-50 text-[10px] font-bold uppercase tracking-widest text-gray-400">
                    <tr>
                        <th class="px-8 py-4 text-left">Content Preview</th>
                        <th class="px-8 py-4 text-left">Target</th>
                        <th class="px-8 py-4 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @forelse($announcements as $item)
                    <tr class="hover:bg-gray-50/30 transition-colors">
                        <td class="px-8 py-6">
                            <div class="flex items-center gap-4">
                                <div class="relative">
                                    @if($item->image) 
                                        <img src="{{ asset('storage/' . $item->image) }}" class="w-14 h-14 rounded-2xl object-cover border border-gray-100 shadow-sm"> 
                                    @else
                                        <div class="w-14 h-14 rounded-2xl bg-gray-100 flex items-center justify-center text-gray-300 border border-dashed">
                                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2"/></svg>
                                        </div>
                                    @endif
                                    
                                    @if($item->is_active)
                                        <span class="absolute -top-1 -right-1 flex h-3 w-3">
                                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                            <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                                        </span>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-sm text-gray-900 leading-tight">{{ $item->title ?? 'Untitled Pop Up' }}</div>
                                    <div class="text-[11px] text-gray-400 mt-1 line-clamp-1 max-w-[250px]">{{ $item->message ?? 'No description provided.' }}</div>
                                    @if($item->button_link)
                                        <div class="text-[9px] text-blue-500 font-bold mt-1 uppercase tracking-tighter">🔗 Link Connected</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="px-8 py-6">
                            <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-lg text-[9px] font-black uppercase tracking-tighter border border-gray-200">
                                {{ $item->target_page }}
                            </span>
                        </td>
                        <td class="px-8 py-6 text-right">
                            <form action="{{ route('admin.popup.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Hapus pengumuman ini?')">
                                @csrf 
                                @method('DELETE')
                                <button type="submit" class="p-3 text-gray-300 hover:text-red-500 hover:bg-red-50 rounded-xl transition-all">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2"/>
                                    </svg>
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" class="px-8 py-20 text-center text-gray-400 italic text-sm">Belum ada history pengumuman.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection