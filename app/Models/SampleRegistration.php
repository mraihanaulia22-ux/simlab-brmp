<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model SampleRegistration: mewakili tabel `sample_registrations` (header transaksi penerimaan sampel).
 * 1 nomor registrasi (REG-YYYYMM-0001) bisa menampung 1 atau lebih baris sampel.
 */
class SampleRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_number',
        'customer_id',
        'received_by',
        'received_at',
        'notes',
    ];

    // Ubah kolom tanggal terima menjadi objek Carbon agar mudah diformat (contoh: ->format('d/m/Y')).
    protected function casts(): array
    {
        return [
            'received_at' => 'datetime',
        ];
    }

    // Relasi: 1 registrasi dimiliki oleh 1 pelanggan.
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    // Relasi: 1 registrasi dicatat oleh 1 petugas penerima (tabel users).
    public function receiver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    // Relasi: 1 registrasi memiliki banyak detail sampel.
    public function samples(): HasMany
    {
        return $this->hasMany(Sample::class, 'registration_id');
    }
}
