<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tambahan untuk tabel `users`:
 * menambahkan kolom `role` (hak akses) dan `signature_image` (tanda tangan PDF #10).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Role petugas: admin, petugas_penerima, atau analis (verifikator).
            $table->enum('role', ['admin', 'petugas_penerima', 'analis'])
                ->default('petugas_penerima')
                ->after('password');

            // Path file gambar tanda tangan petugas (boleh kosong/nullable).
            $table->string('signature_image')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'signature_image']);
        });
    }
};
