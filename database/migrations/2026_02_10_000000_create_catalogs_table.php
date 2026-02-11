<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalogs', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('asset_id')->nullable()->index();
            $table->string('category')->nullable();
            $table->string('classification')->nullable();
            $table->text('description')->nullable();
            $table->string('detail_item')->nullable();
            $table->string('item_name')->nullable();
            $table->decimal('price_estimate', 15, 2)->nullable();
            $table->string('type')->nullable();
            $table->string('warranty')->nullable();
            // tambahan: jika import menyertakan field array/json
            $table->json('level_jabatan')->nullable();
            $table->json('job_function')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('catalogs');
    }
};
