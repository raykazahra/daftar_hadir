<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kehadirans', function (Blueprint $table) {
            $table->string('nama')->nullable()->change();
            $table->string('instansi')->nullable()->change();
            $table->string('kecamatan')->nullable()->change();
            $table->string('hadir_izin')->nullable()->change();
            $table->date('tanggal')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Kolom tetap nullable agar data dinamis yang sudah tersimpan
        // tidak menyebabkan kegagalan saat rollback.
    }
};
