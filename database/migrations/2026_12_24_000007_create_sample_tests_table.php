<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Migration tabel `sample_tests`: tabel penghubung (pivot) many-to-many
 * antara tabel `samples` dan `test_types`.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sample_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sample_id')->constrained('samples')->cascadeOnDelete();
            $table->foreignId('test_type_id')->constrained('test_types')->restrictOnDelete();
            $table->timestamps();

            // Mencegah parameter uji yang sama dipilih dua kali pada 1 sampel.
            $table->unique(['sample_id', 'test_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sample_tests');
    }
};
