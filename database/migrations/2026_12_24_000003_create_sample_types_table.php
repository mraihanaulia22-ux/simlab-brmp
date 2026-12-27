<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tabel `sample_types`: master jenis sampel (Tanah, Air, Tanaman, Pupuk, Lainnya).
 * Mendukung Laporan #1, #2, dan #5.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sample_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();         // Kode singkat unik (contoh: TNH, AIR)
            $table->string('name');                       // Nama jenis sampel
            $table->boolean('is_active')->default(true);  // Status aktif dipakai di form
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sample_types');
    }
};
