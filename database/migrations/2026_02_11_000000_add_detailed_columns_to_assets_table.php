<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            // ===== GENERAL INFORMATION =====
            // asset_id, type, category, classification, item_name sudah ada
            $table->text('additional_information')->nullable()->after('status');

            // ===== DETAIL INFORMATION ASSET =====
            $table->string('screen')->nullable()->after('additional_information');
            $table->string('processor')->nullable();
            $table->string('ram')->nullable();
            $table->string('memory')->nullable();
            $table->string('os_type')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('warranty_type')->nullable();
            $table->date('warranty_start_date')->nullable();
            $table->date('warranty_end_date')->nullable();
            $table->text('accessories')->nullable();
            $table->string('adapter_charger_serial_number')->nullable();
            $table->date('original_install_date')->nullable();
            $table->string('product_id')->nullable();
            $table->string('windows_product_key')->nullable();
            $table->string('office_product_key')->nullable();

            // ===== ADMINISTRATIVE DOCUMENT =====
            $table->string('itrf_number')->nullable();
            $table->string('pr_number')->nullable();
            $table->string('po_number')->nullable();
            $table->string('entitas_pemilik')->nullable();
            $table->string('organizational_unit_pemilik')->nullable();
            $table->string('cost_center_pemilik')->nullable();
            $table->string('gl_account_pemilik')->nullable();
            $table->string('kode_asset_sap')->nullable();
            $table->decimal('price_per_unit', 15, 2)->nullable();
            $table->string('admin_document_file')->nullable();
            $table->date('setup_date')->nullable();

            // ===== IDENTITAS ALOKASI =====
            $table->string('nrp_alokasi')->nullable();
            $table->string('nama_alokasi')->nullable();
            $table->string('posisi_alokasi')->nullable();
            $table->string('organizational_unit_alokasi')->nullable();
            $table->string('entitas_alokasi')->nullable();
            $table->string('no_hp_alokasi')->nullable();
            $table->string('email_alokasi')->nullable();
            $table->string('username_ad_alokasi')->nullable();
            $table->string('pin_mfd_alokasi')->nullable();

            // ===== DATA ATASAN =====
            $table->string('nrp_atasan')->nullable();
            $table->string('nama_atasan')->nullable();
            $table->string('posisi_atasan')->nullable();
            $table->string('organizational_unit_atasan')->nullable();
            $table->string('entitas_atasan')->nullable();
            $table->string('no_telepon_atasan')->nullable();
            $table->string('email_atasan')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('assets', function (Blueprint $table) {
            $table->dropColumn([
                'additional_information',
                'screen', 'processor', 'ram', 'memory', 'os_type', 'serial_number',
                'warranty_type', 'warranty_start_date', 'warranty_end_date', 'accessories',
                'adapter_charger_serial_number', 'original_install_date', 'product_id',
                'windows_product_key', 'office_product_key',
                'itrf_number', 'pr_number', 'po_number', 'entitas_pemilik',
                'organizational_unit_pemilik', 'cost_center_pemilik', 'gl_account_pemilik',
                'kode_asset_sap', 'price_per_unit', 'admin_document_file', 'setup_date',
                'nrp_alokasi', 'nama_alokasi', 'posisi_alokasi', 'organizational_unit_alokasi',
                'entitas_alokasi', 'no_hp_alokasi', 'email_alokasi', 'username_ad_alokasi',
                'pin_mfd_alokasi',
                'nrp_atasan', 'nama_atasan', 'posisi_atasan', 'organizational_unit_atasan',
                'entitas_atasan', 'no_telepon_atasan', 'email_atasan',
            ]);
        });
    }
};
