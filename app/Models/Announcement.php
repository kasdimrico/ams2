<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    // Daftarkan semua kolom agar bisa disimpan ke database
    protected $fillable = [
        'title', 
        'message', 
        'target_page', 
        'image', 
        'button_link', 
        'end_at', 
        'is_active'
    ];

    // Opsional: Memastikan end_at dibaca sebagai objek tanggal
    protected $casts = [
        'end_at' => 'datetime',
        'is_active' => 'boolean',
    ];
}