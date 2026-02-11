<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catalog extends Model
{
    use HasFactory;

    protected $table = 'catalogs';

    protected $fillable = [
        'asset_id',
        'category',
        'classification',
        'description',
        'detail_item',
        'item_name',
        'price_estimate',
        'type',
        'warranty',
        'level_jabatan',
        'job_function',
    ];

    protected $casts = [
        'level_jabatan' => 'array',
        'job_function' => 'array',
        'price_estimate' => 'decimal:2',
    ];
}
