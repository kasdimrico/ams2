<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('posisi')->nullable()->after('name');
            $table->string('pangkat')->nullable()->after('posisi');
            $table->string('sbu')->nullable()->after('pangkat');
            $table->string('lokasi_kerja')->nullable()->after('sbu');
            $table->date('tgl_lahir')->nullable()->after('lokasi_kerja');
            $table->date('join_date')->nullable()->after('tgl_lahir');
            $table->string('no_handphone')->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'posisi',
                'pangkat',
                'sbu',
                'lokasi_kerja',
                'tgl_lahir',
                'join_date',
                'no_handphone',
            ]);
        });
    }
};
