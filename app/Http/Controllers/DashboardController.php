<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use App\Models\SampleRegistration;
use App\Models\SampleType;
use Carbon\Carbon;
use Illuminate\View\View;

/**
 * Controller untuk halaman Dashboard utama (ringkasan angka, meja kerja harian, & grafik 7 hari).
 */
class DashboardController extends Controller
{
    public function index(): View
    {
        // Langkah 1: Hitung ringkasan jumlah sampel per status.
        $totalSamples = Sample::count();
        $completedSamples = Sample::where('status', 'selesai')->count();
        $testingSamples = Sample::where('status', 'dalam_pengujian')->count();
        $acceptedSamples = Sample::where('status', 'diterima')->count();
        $pendingSamples = Sample::where('status', 'menunggu_verifikasi')->count();
        $rejectedSamples = Sample::where('status', 'ditolak')->count();

        $stats = [
            'total_registrations' => SampleRegistration::count(),
            'total_samples' => $totalSamples,
            'menunggu_verifikasi' => $pendingSamples,
            'diterima' => $acceptedSamples,
            'dalam_pengujian' => $testingSamples,
            'selesai' => $completedSamples,
            'ditolak' => $rejectedSamples,
            'completion_pct' => $totalSamples > 0 ? (int) round(($completedSamples / $totalSamples) * 100) : 0,
        ];

        // Langkah 2: Hitung jumlah sampel masuk selama 7 hari terakhir untuk grafik batang.
        $weeklyLabels = [];
        $weeklyCounts = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $weeklyLabels[] = $day->locale('id')->isoFormat('ddd');
            $weeklyCounts[] = Sample::whereHas('registration', function ($query) use ($day) {
                $query->whereDate('received_at', $day);
            })->count();
        }

        // Langkah 3: Ambil daftar antrian verifikasi & penerimaan terbaru untuk tab Meja Kerja.
        $pendingSamplesList = Sample::with(['registration.customer', 'sampleType'])
            ->where('status', 'menunggu_verifikasi')
            ->latest()
            ->limit(6)
            ->get();

        $recentRegistrations = SampleRegistration::with(['customer', 'receiver', 'samples.sampleType'])
            ->latest('received_at')
            ->limit(6)
            ->get();

        // Langkah 4: Ambil jumlah sampel per jenis (Tanah, Air, Tanaman, Pupuk, Lainnya).
        $sampleByTypes = SampleType::withCount('samples')
            ->orderByDesc('samples_count')
            ->get();

        return view('dashboard', compact(
            'stats',
            'weeklyLabels',
            'weeklyCounts',
            'pendingSamplesList',
            'recentRegistrations',
            'sampleByTypes'
        ));
    }
}
