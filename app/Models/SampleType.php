<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model SampleType: mewakili tabel `sample_types` (master jenis sampel: Tanah, Air, Tanaman, Pupuk, Lainnya).
 */
class SampleType extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'is_active',
    ];

    // Ubah nilai 0/1 dari database menjadi true/false (boolean) di PHP.
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Relasi: 1 jenis sampel bisa dimiliki oleh banyak data sampel yang masuk.
    public function samples(): HasMany
    {
        return $this->hasMany(Sample::class);
    }
}
