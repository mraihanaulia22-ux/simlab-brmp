<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tabel `test_types`: master parameter / jenis pengujian laboratorium.
 * Mendukung Laporan #6 (Berdasarkan Jenis Pengujian).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('test_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();         // Kode singkat unik (contoh: PH, NTOT)
            $table->string('name');                       // Nama parameter uji
            $table->string('unit', 50)->nullable();       // Satuan hasil (%, ppm, pH, dll)
            $table->boolean('is_active')->default(true);  // Status aktif dipakai di form
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('test_types');
    }
};
