<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssetInventory extends Model
{
    use HasFactory;

    protected $table = 'asset_inventories'; // Memastikan Laravel tahu nama tabelnya

    protected $fillable = [
        'asset_id', 
        'catalog_id', 
        'serial_number', 
        'condition',
        'spec_processor', 
        'spec_ram', 
        'spec_storage', 
        'warranty_start', 
        'warranty_end'
    ];

    public function catalog()
    {
        return $this->belongsTo(Asset::class, 'catalog_id');
    }
}