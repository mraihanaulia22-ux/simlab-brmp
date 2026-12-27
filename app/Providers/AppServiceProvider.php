<?php

namespace App\Providers;

use App\Models\Sample;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

/**
 * Provider utama aplikasi.
 * Di sini kita mengirim data notifikasi verifikasi secara otomatis ke layout utama (layouts/app.blade.php)
 * agar tidak perlu menulis query yang sama berulang-ulang di setiap Controller.
 */
class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // View::composer akan dijalankan setiap kali file layouts/app.blade.php dirender.
        View::composer('layouts.app', function ($view) {
            $pendingCount = 0;
            $pendingNotifications = collect();

            // Pastikan user sudah login dan tabel samples sudah ada di database.
            if (Auth::check() && Schema::hasTable('samples')) {
                $pendingCount = Sample::where('status', 'menunggu_verifikasi')->count();

                // Ambil maksimal 5 sampel terbaru yang menunggu verifikasi untuk dropdown lonceng topbar.
                $pendingNotifications = Sample::with(['registration.customer', 'sampleType'])
                    ->where('status', 'menunggu_verifikasi')
                    ->latest()
                    ->limit(5)
                    ->get();
            }

            // Kirim kedua variabel ini ke sidebar (badge angka) dan dropdown notifikasi di topbar.
            $view->with([
                'pendingVerificationCount' => $pendingCount,
                'pendingNotifications' => $pendingNotifications,
            ]);
        });
    }
}
