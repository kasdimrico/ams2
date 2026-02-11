<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('asset_registries', function (Blueprint $header) {
            $header->id();
            $header->string('asset_code')->unique(); // Kode seperti AST-2026-001
            $header->enum('status', ['available', 'used', 'disposal'])->default('available');
            $header->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('asset_registries');
    }
};