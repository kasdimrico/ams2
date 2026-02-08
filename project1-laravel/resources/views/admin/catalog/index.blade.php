@extends('layouts.admin')
@section('title', 'Asset Catalog')

@section('admin_content')
<div x-data="{ 
    openCreate: false, 
    openEdit: false, 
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
    @include('admin.catalog.partials._modal_create')
    @include('admin.catalog.partials._modal_edit')

</div>
@endsection