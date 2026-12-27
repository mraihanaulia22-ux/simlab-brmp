<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tabel `sample_activity_logs`: mencatat riwayat aksi petugas terhadap sampel.
 * Data ini menjadi sumber akurat untuk Laporan #7 (Aktivitas Petugas).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sample_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sample_id')->constrained('samples')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();

            // Jenis aksi yang dicatat sistem secara otomatis.
            $table->enum('action', [
                'diterima_loket',
                'diverifikasi',
                'ditolak',
                'mulai_uji',
                'selesai',
            ]);

            $table->timestamp('action_at')->useCurrent();
            $table->timestamps();

            // Index mempercepat perhitungan rekap per petugas & filter tanggal Laporan #7.
            $table->index(['user_id', 'action']);
            $table->index('action_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sample_activity_logs');
    }
};
