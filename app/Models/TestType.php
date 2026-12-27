<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Model TestType: mewakili tabel `test_types` (master parameter pengujian seperti pH, Kadar Air, N-Total).
 */
class TestType extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'unit',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    // Relasi many-to-many melalui tabel penghubung `sample_tests`.
    // 1 parameter uji bisa diminta oleh banyak sampel, dan 1 sampel bisa meminta banyak parameter uji.
    public function samples(): BelongsToMany
    {
        return $this->belongsToMany(Sample::class, 'sample_tests')->withTimestamps();
    }
}
