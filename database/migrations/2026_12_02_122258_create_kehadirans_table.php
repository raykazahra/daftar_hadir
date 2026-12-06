<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kehadirans', function (Blueprint $table) {
            $table->id();

            // Pemilik data berdasarkan akun yang login
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->integer('nomor')->nullable();
            $table->string('nama');
            $table->string('instansi');
            $table->string('kecamatan');
            $table->string('hadir_izin');
            $table->date('tanggal');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kehadirans');
    }
};
