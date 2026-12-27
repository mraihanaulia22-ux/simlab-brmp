<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model SampleActivityLog: mewakili tabel `sample_activity_logs` (jejak aktivitas petugas).
 * Dipakai untuk menghasilkan Laporan #7 (Aktivitas Petugas: diterima, diverifikasi, ditolak).
 */
class SampleActivityLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'sample_id',
        'user_id',
        'action',
        'action_at',
    ];

    // Ubah kolom waktu aksi menjadi objek Carbon.
    protected function casts(): array
    {
        return [
            'action_at' => 'datetime',
        ];
    }

    // Relasi: log ini mencatat aktivitas pada 1 sampel.
    public function sample(): BelongsTo
    {
        return $this->belongsTo(Sample::class);
    }

    // Relasi: log ini dilakukan oleh 1 petugas (tabel users).
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
