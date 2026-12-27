<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Customer: mewakili tabel `customers` (data pelanggan atau instansi pengirim sampel).
 */
class Customer extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi melalui form tambah/edit pelanggan.
    protected $fillable = [
        'name',
        'institution',
        'phone',
        'email',
        'address',
    ];

    // Relasi: 1 pelanggan dapat menyerahkan sampel berkali-kali (banyak registrasi).
    public function registrations(): HasMany
    {
        return $this->hasMany(SampleRegistration::class);
    }
}
