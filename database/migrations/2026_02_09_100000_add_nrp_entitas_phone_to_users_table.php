<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nrp')->nullable()->after('id');
            $table->string('entitas')->nullable()->after('email');
            $table->string('phone')->nullable()->after('entitas');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nrp', 'entitas', 'phone']);
        });
    }
};
