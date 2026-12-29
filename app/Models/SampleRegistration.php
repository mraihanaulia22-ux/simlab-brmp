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

    public const PAYMENT_STATUSES = [
        'belum_bayar' => 'Belum Bayar',
        'dp' => 'DP / Sebagian',
        'lunas' => 'Lunas',
    ];

    protected $fillable = [
        'registration_number',
        'customer_id',
        'received_by',
        'received_at',
        'notes',
        'project_title',
        'total_price',
        'payment_status',
        'paid_amount',
        'paid_at',
        'analysis_completed_at',
        'lhu_received_at',
        'payment_notes',
    ];

    // Ubah kolom tanggal menjadi objek Carbon dan nominal menjadi integer.
    protected function casts(): array
    {
        return [
            'received_at' => 'datetime',
            'paid_at' => 'datetime',
            'analysis_completed_at' => 'date',
            'lhu_received_at' => 'date',
            'total_price' => 'integer',
            'paid_amount' => 'integer',
        ];
    }

    public function paymentStatusLabel(): string
    {
        return self::PAYMENT_STATUSES[$this->payment_status] ?? $this->payment_status;
    }

    public function paymentStatusBadgeClass(): string
    {
        return match ($this->payment_status) {
            'lunas' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
            'dp' => 'bg-amber-50 text-amber-700 border-amber-200/80',
            default => 'bg-rose-50 text-rose-700 border-rose-200/80',
        };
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
