@extends('layouts.admin')
@section('title', 'Asset Catalog')

@section('admin_content')
<div x-data="{ 
    openCreate: false, 
    openEdit: false, 
    openImport: false,
    selectedCategory: '',
    currentAsset: { level_jabatan: [], job_function: [] },
    // Sinkronisasi data dari Controller
    availableIds: {{ json_encode($masterData['available_ids']) }},
    types: {{ json_encode($masterData['types']) }},
    classifications: {{ json_encode($masterData['classifications']) }},
    categories: {{ json_encode($masterData['categories']) }},
    jobFunctions: {{ json_encode($masterData['jobFunctions']) }},
    levels: {{ json_encode($masterData['levels']) }},

    toggleSelection(list, item) {
        const index = list.indexOf(item);
        if (index > -1) { list.splice(index, 1); } 
        else { list.push(item); }
    },

    editItem(asset) {
        this.currentAsset = JSON.parse(JSON.stringify(asset));
        this.selectedCategory = this.currentAsset.category;
        this.currentAsset.level_jabatan = typeof this.currentAsset.level_jabatan === 'string' ? JSON.parse(this.currentAsset.level_jabatan) : (this.currentAsset.level_jabatan || []);
        this.currentAsset.job_function = typeof this.currentAsset.job_function === 'string' ? JSON.parse(this.currentAsset.job_function) : (this.currentAsset.job_function || []);
        this.openEdit = true;
    }
}">


    @include('admin.catalog.partials._table')

    <!-- Modal Import Excel (langsung di index, dikontrol root Alpine.js) -->
    <div x-show="openImport" x-cloak class="fixed inset-0 z-[99] flex items-center justify-center bg-black/40 backdrop-blur-sm p-4">
        <div @click.away="openImport = false" class="bg-white rounded-2xl w-full max-w-md p-8 text-left shadow-2xl relative">
            <button @click="openImport = false" class="absolute top-3 right-3 text-gray-400 hover:text-red-500 text-xl">&times;</button>
            <h2 class="text-xl font-bold mb-6 text-gray-900">Import Catalog</h2>
            
            <form action="{{ route('admin.catalog.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Pilih File (xlsx, xls, csv)</label>
                    <input type="file" name="excel_file" accept=".xlsx,.xls,.csv" class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" required>
                </div>

                <div class="flex justify-end gap-2 mt-6">
                    <button type="button" @click="openImport = false" class="px-4 py-2 rounded bg-gray-200 text-gray-700 hover:bg-gray-300 transition">Batal</button>
                    <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded-full font-bold text-sm shadow hover:bg-green-700 transition-all">📤 Import</button>
                </div>
            </form>

            <div class="mt-4 pt-4 border-t border-gray-200">
                <a href="/catalog_template.csv" download class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 text-sm font-semibold">
                    📥 Download Template
                </a>
            </div>
        </div>
    </div>

    @include('admin.catalog.partials._modal_create')
    @include('admin.catalog.partials._modal_edit')

</div>
@endsection