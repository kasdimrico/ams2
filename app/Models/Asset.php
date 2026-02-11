<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Asset extends Model
{
    protected $fillable = [
        // ===== GENERAL INFORMATION =====
        'asset_id', 
        'type', 
        'classification', 
        'category', 
        'item_name', 
        'detail_item', 
        'description', 
        'status',
        'additional_information',
        
        // ===== DETAIL INFORMATION ASSET =====
        'screen',
        'processor',
        'ram',
        'memory',
        'os_type',
        'serial_number',
        'warranty_type',
        'warranty_start_date',
        'warranty_end_date',
        'accessories',
        'adapter_charger_serial_number',
        'original_install_date',
        'product_id',
        'windows_product_key',
        'office_product_key',
        'price_estimate',
        'warranty',
        'level_jabatan', 
        'job_function',
        
        // ===== ADMINISTRATIVE DOCUMENT =====
        'itrf_number',
        'pr_number',
        'po_number',
        'entitas_pemilik',
        'organizational_unit_pemilik',
        'cost_center_pemilik',
        'gl_account_pemilik',
        'kode_asset_sap',
        'price_per_unit',
        'admin_document_file',
        'setup_date',
        
        // ===== IDENTITAS ALOKASI =====
        'nrp_alokasi',
        'nama_alokasi',
        'posisi_alokasi',
        'organizational_unit_alokasi',
        'entitas_alokasi',
        'no_hp_alokasi',
        'email_alokasi',
        'username_ad_alokasi',
        'pin_mfd_alokasi',
        
        // ===== DATA ATASAN =====
        'nrp_atasan',
        'nama_atasan',
        'posisi_atasan',
        'organizational_unit_atasan',
        'entitas_atasan',
        'no_telepon_atasan',
        'email_atasan',
    ];

    protected $casts = [
        'level_jabatan' => 'array',
        'job_function' => 'array',
        'price_estimate' => 'integer',
        'price_per_unit' => 'decimal:2',
        'warranty_start_date' => 'date',
        'warranty_end_date' => 'date',
        'original_install_date' => 'date',
        'setup_date' => 'date',
    ];
}