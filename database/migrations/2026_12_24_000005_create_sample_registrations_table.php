<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tabel `sample_registrations`: header transaksi penerimaan sampel.
 * restrictOnDelete() menjaga agar pelanggan/petugas yang sudah punya transaksi tidak terhapus.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sample_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number', 50)->unique(); // Format otomatis: REG-YYYYMM-0001
            $table->foreignId('customer_id')->constrained('customers')->restrictOnDelete();
            $table->foreignId('received_by')->constrained('users')->restrictOnDelete();
            $table->dateTime('received_at');                     // Tanggal & jam sampel diterima
            $table->text('notes')->nullable();                   // Catatan tambahan (opsional)
            $table->timestamps();

            // Index mempercepat filter laporan berdasarkan rentang tanggal penerimaan.
            $table->index('received_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sample_registrations');
    }
};
