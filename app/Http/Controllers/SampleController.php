<?php

namespace App\Http\Controllers;

use App\Models\Sample;
use App\Models\SampleActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller untuk daftar sampel, verifikasi kelayakan, dan perubahan status pengujian.
 */
class SampleController extends Controller
{
    /**
     * Aturan perpindahan status yang diizinkan (agar status tidak melompat sembarangan).
     */
    private const ALLOWED_TRANSITIONS = [
        'menunggu_verifikasi' => ['diterima', 'ditolak'],
        'diterima' => ['dalam_pengujian'],
        'dalam_pengujian' => ['selesai'],
    ];

    /**
     * Pemetaan status baru ke nama aksi pada tabel log aktivitas petugas.
     */
    private const ACTION_MAP = [
        'diterima' => 'diverifikasi',
        'ditolak' => 'ditolak',
        'dalam_pengujian' => 'mulai_uji',
        'selesai' => 'selesai',
    ];

    /**
     * Menampilkan daftar sampel lengkap dengan filter tab status dan pencarian.
     */
    public function index(Request $request): View
    {
        $status = $request->string('status')->toString();
        $search = $request->string('search')->toString();

        // Langkah 1: Hitung jumlah sampel untuk masing-masing tab filter status.
        $rawCounts = Sample::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $statusCounts = [
            'all' => $rawCounts->sum(),
            'menunggu_verifikasi' => $rawCounts['menunggu_verifikasi'] ?? 0,
            'diterima' => $rawCounts['diterima'] ?? 0,
            'dalam_pengujian' => $rawCounts['dalam_pengujian'] ?? 0,
            'selesai' => $rawCounts['selesai'] ?? 0,
            'ditolak' => $rawCounts['ditolak'] ?? 0,
        ];

        // Langkah 2: Susun query daftar sampel.
        $query = Sample::with(['registration.customer', 'sampleType', 'testTypes', 'verifier']);

        // Filter berdasarkan tab status (jika dipilih dan valid).
        if ($status !== '' && array_key_exists($status, Sample::STATUSES)) {
            $query->where('status', $status);
        }

        // Filter pencarian dibungkus dalam 1 grup where() agar tidak membocorkan filter status di atas.
        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('sample_code', 'like', "%{$search}%")
                    ->orWhere('sample_name', 'like', "%{$search}%")
                    ->orWhereHas('registration', function ($regQuery) use ($search) {
                        $regQuery->where('registration_number', 'like', "%{$search}%");
                    });
            });
        }

        $samples = $query->latest()->paginate(12)->withQueryString();

        return view('samples.index', compact('samples', 'status', 'search', 'statusCounts'));
    }

    /**
     * Memperbarui status sampel sesuai alur yang diizinkan dan mencatat aktivitas petugas.
     */
    public function updateStatus(Request $request, Sample $sample): RedirectResponse
    {
        // Langkah 1: Validasi nilai status yang dikirim dari tombol aksi.
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Sample::STATUSES))],
        ]);

        $newStatus = $data['status'];
        $allowedNextStatuses = self::ALLOWED_TRANSITIONS[$sample->status] ?? [];

        // Langkah 2: Cek apakah perpindahan status sesuai aturan alur laboratorium.
        if (! in_array($newStatus, $allowedNextStatuses, true)) {
            return back()->with('error', 'Perubahan status tidak valid untuk kondisi sampel saat ini.');
        }

        // Langkah 3: Simpan perubahan status dan log aktivitas dalam 1 transaksi database.
        DB::transaction(function () use ($sample, $newStatus, $request) {
            $updateData = ['status' => $newStatus];

            // Catat siapa verifikator yang menerima/menolak sampel.
            if (in_array($newStatus, ['diterima', 'ditolak'], true)) {
                $updateData['verified_by'] = $request->user()->id;
            }

            $sample->update($updateData);

            SampleActivityLog::create([
                'sample_id' => $sample->id,
                'user_id' => $request->user()->id,
                'action' => self::ACTION_MAP[$newStatus],
                'action_at' => now(),
            ]);
        });

        $labelStatus = Sample::STATUSES[$newStatus];

        return back()->with('success', "Status sampel {$sample->sample_code} berhasil diubah menjadi {$labelStatus}.");
    }
}
