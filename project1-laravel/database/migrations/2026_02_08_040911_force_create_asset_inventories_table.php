<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_inventories', function (Blueprint $table) {
            $table->id();
            $table->string('asset_id')->unique(); 
            $table->foreignId('catalog_id')->constrained('assets')->onDelete('cascade');
            $table->string('serial_number')->unique();
            $table->string('condition')->default('Good');
            $table->string('spec_processor')->nullable();
            $table->string('spec_ram')->nullable();
            $table->string('spec_storage')->nullable();
            $table->date('warranty_start')->nullable();
            $table->date('warranty_end')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_inventories');
    }
};