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
    Schema::create('announcements', function (Blueprint $table) {
        $table->id();
        // Sekarang title dan message kita buat nullable (boleh kosong)
        $table->string('title')->nullable(); 
        $table->text('message')->nullable(); 
        
        $table->string('image')->nullable(); 
        $table->string('button_link')->nullable();
        $table->timestamp('end_at')->nullable();
        
        $table->string('target_page')->default('homepage'); 
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('announcements');
    }
};

