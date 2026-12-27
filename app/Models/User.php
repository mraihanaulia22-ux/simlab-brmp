<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * Model User: mewakili tabel `users` (akun petugas yang bisa login ke sistem).
 */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // Daftar kode role di database beserta label yang ditampilkan ke pengguna.
    public const ROLES = [
        'admin' => 'Administrator',
        'petugas_penerima' => 'Petugas Penerima',
        'analis' => 'Verifikator / Analis',
    ];

    // Daftar kolom yang aman untuk diisi secara massal (create / update).
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'signature_image',
    ];

    // Kolom rahasia yang tidak akan ikut dikirim jika data user diubah menjadi JSON/array.
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Mengubah tipe data kolom secara otomatis (contoh: password otomatis di-hash bcrypt).
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Mengembalikan nama role yang rapi untuk ditampilkan di tampilan Blade.
    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }

    // Mengecek apakah user ini memiliki role admin.
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Relasi: 1 petugas bisa menerima banyak transaksi registrasi sampel.
    public function receivedRegistrations(): HasMany
    {
        return $this->hasMany(SampleRegistration::class, 'received_by');
    }

    // Relasi: 1 petugas bisa memiliki banyak catatan log aktivitas.
    public function activityLogs(): HasMany
    {
        return $this->hasMany(SampleActivityLog::class);
    }
}
