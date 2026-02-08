<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    // Daftarkan SEMUA kolom yang boleh diisi secara massal
    protected $fillable = [
        'asset_id', 
        'type', 
        'classification', 
        'category', 
        'item_name', 
        'detail_item', 
        'description', 
        'price_estimate', // Ini yang tadi membuat harga tidak masuk
        'warranty', 
        'level_jabatan', 
        'job_function', 
        'status'
    ];

    // Casting sangat penting agar data JSON/Array dari Checkbox 
    // bisa dibaca dengan benar oleh sistem
    protected $casts = [
        'level_jabatan' => 'array',
        'job_function' => 'array',
        'price_estimate' => 'integer',
    ];
}