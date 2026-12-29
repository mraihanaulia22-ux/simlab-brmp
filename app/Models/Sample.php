<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Sample: mewakili tabel `samples` (detail masing-masing sampel uji).
 */
class Sample extends Model
{
    use HasFactory;

    // Daftar kode status resmi di database beserta teks label untuk tampilan.
    public const STATUSES = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'diterima' => 'Diterima',
        'dalam_pengujian' => 'Dalam Pengujian',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    public const PACKAGINGS = [
        'Kantong Plastik',
        'Botol',
        'Amplop',
        'Lainnya',
    ];

    public const CONDITIONS = [
        'Basah',
        'Lembab',
        'Kering',
    ];

    protected $fillable = [
        'registration_id',
        'sample_type_id',
        'sample_code',
        'customer_sample_code',
        'sample_name',
        'quantity',
        'unit',
        'weight_grams',
        'packaging',
        'condition',
        'origin_village',
        'origin_district',
        'origin_regency',
        'origin_province',
        'origin_gps',
        'price',
        'status',
        'verified_by',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'integer',
            'weight_grams' => 'float',
        ];
    }

    // Mengubah kode status (misal: menunggu_verifikasi) menjadi teks rapi (Menunggu Verifikasi).
    public function statusLabel(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }

    // Menentukan class warna badge Tailwind CSS sesuai status sampel.
    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'menunggu_verifikasi' => 'bg-amber-50 text-amber-700 border-amber-200/80',
            'diterima' => 'bg-emerald-50 text-emerald-700 border-emerald-200/80',
            'dalam_pengujian' => 'bg-slate-100 text-slate-700 border-slate-300/80',
            'selesai' => 'bg-emerald-700 text-white border-emerald-700',
            'ditolak' => 'bg-rose-50 text-rose-700 border-rose-200/80',
            default => 'bg-slate-100 text-slate-700 border-slate-200',
        };
    }

    // Relasi: sampel ini bagian dari 1 header registrasi penerimaan.
    public function registration(): BelongsTo
    {
        return $this->belongsTo(SampleRegistration::class, 'registration_id');
    }

    // Relasi: sampel ini memiliki 1 jenis sampel (Tanah / Air / Tanaman / Pupuk / Lainnya).
    public function sampleType(): BelongsTo
    {
        return $this->belongsTo(SampleType::class);
    }

    // Relasi: petugas yang memverifikasi (menerima/menolak) sampel ini.
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    // Relasi many-to-many ke parameter pengujian yang diminta melalui tabel pivot `sample_tests`.
    public function testTypes(): BelongsToMany
    {
        return $this->belongsToMany(TestType::class, 'sample_tests')->withTimestamps();
    }

    // Relasi: 1 sampel punya banyak catatan riwayat aktivitas petugas.
    public function activityLogs(): HasMany
    {
        return $this->hasMany(SampleActivityLog::class);
    }
}
