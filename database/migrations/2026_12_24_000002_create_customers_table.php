<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tabel `customers`: menyimpan data pelanggan atau instansi pengirim sampel.
 * Mendukung Laporan #1, #8, dan Bukti Penerimaan Sampel (#10).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');                       // Nama lengkap pelanggan
            $table->string('institution')->nullable();    // Nama instansi / kelompok tani
            $table->string('phone', 30)->nullable();      // Nomor telepon / WhatsApp
            $table->string('email')->nullable();          // Email (opsional)
            $table->text('address')->nullable();          // Alamat lengkap
            $table->timestamps();                         // Kolom created_at & updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
