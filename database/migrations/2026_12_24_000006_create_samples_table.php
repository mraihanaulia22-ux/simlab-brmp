<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tabel `samples`: detail setiap sampel dalam 1 nomor registrasi.
 * - cascadeOnDelete() pada registration_id: jika header registrasi dihapus, detail ikut terhapus.
 * - restrictOnDelete() pada sample_type_id: jenis sampel yang sedang dipakai tidak boleh dihapus.
 * - nullOnDelete() pada verified_by: jika verifikator dihapus, data sampel tetap aman (jadi NULL).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('samples', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')->constrained('sample_registrations')->cascadeOnDelete();
            $table->foreignId('sample_type_id')->constrained('sample_types')->restrictOnDelete();
            $table->string('sample_code', 50)->unique(); // Format otomatis: SMP-YYYYMM-0001
            $table->string('sample_name');               // Nama / identitas sampel
            $table->unsignedInteger('quantity')->default(1);
            $table->string('unit', 30)->default('kantong');

            // Alur status sampel (status `ditolak` tetap ada untuk Laporan #3 dan #7).
            $table->enum('status', [
                'menunggu_verifikasi',
                'diterima',
                'dalam_pengujian',
                'selesai',
                'ditolak',
            ])->default('menunggu_verifikasi');

            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Index mempercepat filter tab status di halaman Verifikasi & Status Sampel.
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('samples');
    }
};
