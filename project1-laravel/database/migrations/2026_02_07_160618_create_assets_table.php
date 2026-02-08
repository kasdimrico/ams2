<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('assets', function (Blueprint $table) {
        $table->id();
        $table->string('asset_id')->unique();
        $table->string('type');
        $table->string('classification')->nullable();
        $table->string('category');
        $table->string('item_name');
        $table->text('detail_item')->nullable();
        $table->text('description')->nullable(); // Ini yang bikin error tadi
        $table->integer('price_estimate')->nullable(); // Untuk Est Harga
        $table->string('warranty')->nullable();
        $table->text('level_jabatan')->nullable(); // Simpan JSON
        $table->text('job_function')->nullable();  // Simpan JSON
        $table->string('status')->default('Draft');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assets');
    }
};
