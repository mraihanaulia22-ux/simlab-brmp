<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Sample;
use App\Models\SampleType;
use App\Models\TestType;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller untuk Pusat Laporan dan 7 modul laporan aktif.
 * Catatan: Laporan #4 (Sampel Ditolak) dan #9 (Waktu Penyelesaian) tidak digunakan.
 */
class ReportController extends Controller
{
    /**
     * Halaman Pusat Laporan (Hub Page yang menampilkan 7 kartu pilihan laporan).
     */
    public function index(): View
    {
        return view('reports.index');
    }

    /**
     * Mengambil & memvalidasi rentang tanggal dari filter URL.
     * Jika tanggal tidak diisi atau tidak valid, otomatis memakai awal bulan s/d hari ini.
     */
    private function dateRange(Request $request): array
    {
        $validator = Validator::make($request->all(), [
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date'],
        ]);

        $valid = $validator->valid();

        $start = now()->startOfMonth();
        if (! empty($valid['start_date']) && ! $validator->errors()->has('start_date')) {
            $start = Carbon::parse($valid['start_date'])->startOfDay();
        }

        $end = now()->endOfDay();
        if (! empty($valid['end_date']) && ! $validator->errors()->has('end_date')) {
            $end = Carbon::parse($valid['end_date'])->endOfDay();
        }

        return [$start, $end];
    }

    /**
     * Laporan #1: Laporan Penerimaan Sampel.
     * Menampilkan daftar lengkap sampel yang masuk pada periode tanggal tertentu.
     */
    public function penerimaan(Request $request): View|Response|StreamedResponse
    {
        [$start, $end] = $this->dateRange($request);

        $rows = Sample::with(['registration.customer', 'registration.receiver', 'sampleType'])
            ->whereHas('registration', function ($query) use ($start, $end) {
                $query->whereBetween('received_at', [$start, $end]);
            })
            ->orderByDesc('id')
            ->get();

        if ($request->input('export') === 'pdf') {
            return Pdf::loadView('reports.pdf.penerimaan', compact('rows', 'start', 'end'))
                ->setPaper('a4', 'landscape')
                ->stream('Laporan-Penerimaan-Sampel.pdf');
        }

        if ($request->input('export') === 'csv') {
            $headers = [
                'No. Registrasi', 'Tanggal Penerimaan', 'Nama Pelanggan', 'Instansi',
                'Kode Sampel', 'Jenis Sampel', 'Nama Sampel', 'Jumlah', 'Petugas Penerima',
            ];

            $csvRows = [];
            foreach ($rows as $sample) {
                $csvRows[] = [
                    $sample->registration->registration_number,
                    $sample->registration->received_at->format('d/m/Y H:i'),
                    $sample->registration->customer->name,
                    $sample->registration->customer->institution ?? '-',
                    $sample->sample_code,
                    $sample->sampleType->name,
                    $sample->sample_name,
                    $sample->quantity . ' ' . $sample->unit,
                    $sample->registration->receiver->name,
                ];
            }

            return $this->exportCsv('Laporan-Penerimaan-Sampel.csv', $headers, $csvRows);
        }

        return view('reports.penerimaan', compact('rows', 'start', 'end'));
    }

    /**
     * Laporan #2: Laporan Rekapitulasi Sampel.
     * Menggunakan Eloquent biasa (tanpa DB::raw string) agar aman dari SQL Injection dan mudah dibaca.
     */
    public function rekapitulasi(Request $request): View|Response|StreamedResponse
    {
        [$start, $end] = $this->dateRange($request);

        $sampleTypes = SampleType::with(['samples' => function ($query) use ($start, $end) {
            $query->whereHas('registration', function ($regQuery) use ($start, $end) {
                $regQuery->whereBetween('received_at', [$start, $end]);
            });
        }])
            ->orderBy('name')
            ->get();

        // Hitung total item sampel & total jumlah wadah/unit untuk setiap jenis sampel.
        $rows = $sampleTypes->map(function ($type) {
            $type->total_samples = $type->samples->count();
            $type->total_quantity = $type->samples->sum('quantity');
            return $type;
        });

        if ($request->input('export') === 'pdf') {
            return Pdf::loadView('reports.pdf.rekapitulasi', compact('rows', 'start', 'end'))
                ->setPaper('a4', 'portrait')
                ->stream('Laporan-Rekapitulasi-Sampel.pdf');
        }

        if ($request->input('export') === 'csv') {
            $headers = ['Kode Jenis', 'Jenis Sampel', 'Total Sampel (Item)', 'Total Jumlah Wadah/Unit'];
            $csvRows = [];
            foreach ($rows as $row) {
                $csvRows[] = [$row->code, $row->name, $row->total_samples, $row->total_quantity];
            }

            return $this->exportCsv('Laporan-Rekapitulasi-Sampel.csv', $headers, $csvRows);
        }

        return view('reports.rekapitulasi', compact('rows', 'start', 'end'));
    }

    /**
     * Laporan #3: Laporan Status Sampel.
     * Menampilkan daftar sampel beserta ringkasan jumlah per status.
     */
    public function status(Request $request): View|Response|StreamedResponse
    {
        [$start, $end] = $this->dateRange($request);
        $statusFilter = $request->string('status')->toString();

        // Pastikan statusFilter hanya diterima jika termasuk status resmi.
        if ($statusFilter !== '' && ! array_key_exists($statusFilter, Sample::STATUSES)) {
            $statusFilter = '';
        }

        $query = Sample::with(['registration.customer', 'sampleType'])
            ->whereHas('registration', function ($regQuery) use ($start, $end) {
                $regQuery->whereBetween('received_at', [$start, $end]);
            });

        if ($statusFilter !== '') {
            $query->where('status', $statusFilter);
        }

        $rows = $query->orderByDesc('id')->get();

        // Hitung jumlah sampel untuk masing-masing status.
        $summary = [];
        foreach (Sample::STATUSES as $key => $label) {
            $summary[$key] = [
                'label' => $label,
                'count' => $rows->where('status', $key)->count(),
            ];
        }

        if ($request->input('export') === 'pdf') {
            return Pdf::loadView('reports.pdf.status', compact('rows', 'summary', 'start', 'end', 'statusFilter'))
                ->setPaper('a4', 'landscape')
                ->stream('Laporan-Status-Sampel.pdf');
        }

        if ($request->input('export') === 'csv') {
            $headers = ['No. Registrasi', 'Kode Sampel', 'Nama Sampel', 'Jenis Sampel', 'Pelanggan', 'Status'];
            $csvRows = [];
            foreach ($rows as $sample) {
                $csvRows[] = [
                    $sample->registration->registration_number,
                    $sample->sample_code,
                    $sample->sample_name,
                    $sample->sampleType->name,
                    $sample->registration->customer->name,
                    $sample->statusLabel(),
                ];
            }

            return $this->exportCsv('Laporan-Status-Sampel.csv', $headers, $csvRows);
        }

        return view('reports.status', compact('rows', 'summary', 'start', 'end', 'statusFilter'));
    }

    /**
     * Laporan #5: Laporan Berdasarkan Jenis Sampel.
     * Rekap jumlah sampel Tanah, Air, Tanaman, Pupuk, dan Lainnya.
     */
    public function jenisSampel(Request $request): View|Response|StreamedResponse
    {
        [$start, $end] = $this->dateRange($request);

        $rows = SampleType::withCount([
            'samples as total_samples' => function ($query) use ($start, $end) {
                $query->whereHas('registration', function ($regQuery) use ($start, $end) {
                    $regQuery->whereBetween('received_at', [$start, $end]);
                });
            },
        ])->orderByDesc('total_samples')->get();

        if ($request->input('export') === 'pdf') {
            return Pdf::loadView('reports.pdf.jenis-sampel', compact('rows', 'start', 'end'))
                ->setPaper('a4', 'portrait')
                ->stream('Laporan-Jenis-Sampel.pdf');
        }

        if ($request->input('export') === 'csv') {
            $headers = ['Kode', 'Jenis Sampel', 'Jumlah Sampel'];
            $csvRows = [];
            foreach ($rows as $row) {
                $csvRows[] = [$row->code, $row->name, $row->total_samples];
            }

            return $this->exportCsv('Laporan-Jenis-Sampel.csv', $headers, $csvRows);
        }

        return view('reports.jenis-sampel', compact('rows', 'start', 'end'));
    }

    /**
     * Laporan #6: Laporan Berdasarkan Jenis Pengujian.
     * Rekap jumlah sampel yang meminta masing-masing parameter pengujian.
     */
    public function jenisPengujian(Request $request): View|Response|StreamedResponse
    {
        [$start, $end] = $this->dateRange($request);

        $rows = TestType::withCount([
            'samples as total_samples' => function ($query) use ($start, $end) {
                $query->whereHas('registration', function ($regQuery) use ($start, $end) {
                    $regQuery->whereBetween('received_at', [$start, $end]);
                });
            },
        ])->orderByDesc('total_samples')->get();

        if ($request->input('export') === 'pdf') {
            return Pdf::loadView('reports.pdf.jenis-pengujian', compact('rows', 'start', 'end'))
                ->setPaper('a4', 'portrait')
                ->stream('Laporan-Jenis-Pengujian.pdf');
        }

        if ($request->input('export') === 'csv') {
            $headers = ['Kode', 'Parameter / Jenis Pengujian', 'Satuan', 'Jumlah Sampel'];
            $csvRows = [];
            foreach ($rows as $row) {
                $csvRows[] = [$row->code, $row->name, $row->unit ?? '-', $row->total_samples];
            }

            return $this->exportCsv('Laporan-Jenis-Pengujian.csv', $headers, $csvRows);
        }

        return view('reports.jenis-pengujian', compact('rows', 'start', 'end'));
    }

    /**
     * Laporan #7: Laporan Aktivitas Petugas.
     * Menghitung jumlah sampel yang diterima, diverifikasi, dan ditolak oleh tiap petugas.
     */
    public function aktivitasPetugas(Request $request): View|Response|StreamedResponse
    {
        [$start, $end] = $this->dateRange($request);

        $rows = User::query()
            ->withCount([
                'activityLogs as diterima_count' => function ($query) use ($start, $end) {
                    $query->where('action', 'diterima_loket')->whereBetween('action_at', [$start, $end]);
                },
                'activityLogs as diverifikasi_count' => function ($query) use ($start, $end) {
                    $query->where('action', 'diverifikasi')->whereBetween('action_at', [$start, $end]);
                },
                'activityLogs as ditolak_count' => function ($query) use ($start, $end) {
                    $query->where('action', 'ditolak')->whereBetween('action_at', [$start, $end]);
                },
            ])
            ->orderBy('name')
            ->get();

        if ($request->input('export') === 'pdf') {
            return Pdf::loadView('reports.pdf.aktivitas-petugas', compact('rows', 'start', 'end'))
                ->setPaper('a4', 'portrait')
                ->stream('Laporan-Aktivitas-Petugas.pdf');
        }

        if ($request->input('export') === 'csv') {
            $headers = ['Nama Petugas', 'Role', 'Diterima (Loket)', 'Diverifikasi', 'Ditolak'];
            $csvRows = [];
            foreach ($rows as $row) {
                $csvRows[] = [
                    $row->name,
                    $row->roleLabel(),
                    $row->diterima_count,
                    $row->diverifikasi_count,
                    $row->ditolak_count,
                ];
            }

            return $this->exportCsv('Laporan-Aktivitas-Petugas.csv', $headers, $csvRows);
        }

        return view('reports.aktivitas-petugas', compact('rows', 'start', 'end'));
    }

    /**
     * Laporan #8: Laporan Penerimaan Berdasarkan Pelanggan.
     * Menampilkan riwayat registrasi dan total sampel per pelanggan/instansi.
     */
    public function pelanggan(Request $request): View|Response|StreamedResponse
    {
        [$start, $end] = $this->dateRange($request);
        $customerId = $request->integer('customer_id') ?: null;

        $customers = Customer::orderBy('name')->get();

        $query = Customer::query();
        if ($customerId) {
            $query->where('id', $customerId);
        }

        $rows = $query->with([
            'registrations' => function ($regQuery) use ($start, $end) {
                $regQuery->whereBetween('received_at', [$start, $end])->with('samples');
            },
        ])
            ->orderBy('name')
            ->get();

        foreach ($rows as $customer) {
            $customer->total_registrations = $customer->registrations->count();
            $customer->total_samples = $customer->registrations->sum(function ($registration) {
                return $registration->samples->count();
            });
        }

        if ($request->input('export') === 'pdf') {
            return Pdf::loadView('reports.pdf.pelanggan', compact('rows', 'start', 'end'))
                ->setPaper('a4', 'landscape')
                ->stream('Laporan-Penerimaan-Pelanggan.pdf');
        }

        if ($request->input('export') === 'csv') {
            $headers = [
                'Nama Pelanggan', 'Instansi', 'Jumlah Registrasi',
                'Jumlah Sampel Diserahkan', 'Riwayat No. Registrasi',
            ];
            $csvRows = [];
            foreach ($rows as $customer) {
                $csvRows[] = [
                    $customer->name,
                    $customer->institution ?? '-',
                    $customer->total_registrations,
                    $customer->total_samples,
                    $customer->registrations->pluck('registration_number')->implode(', '),
                ];
            }

            return $this->exportCsv('Laporan-Penerimaan-Pelanggan.csv', $headers, $csvRows);
        }

        return view('reports.pelanggan', compact('rows', 'customers', 'customerId', 'start', 'end'));
    }

    /**
     * Membuat file CSV (format UTF-8 agar rapi dibuka di Microsoft Excel).
     * Dilengkapi pencegahan CSV Formula Injection.
     */
    private function exportCsv(string $filename, array $headers, array $rows): StreamedResponse
    {
        return response()->streamDownload(function () use ($headers, $rows) {
            $handle = fopen('php://output', 'w');

            // UTF-8 BOM supaya karakter khusus terbaca normal di Microsoft Excel.
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, $headers);

            foreach ($rows as $row) {
                $safeRow = [];
                foreach ($row as $cell) {
                    $text = (string) $cell;
                    // Cegah Excel mengeksekusi isi sel yang diawali karakter formula (=, +, -, @).
                    if ($text !== '' && in_array($text[0], ['=', '+', '-', '@'], true)) {
                        $text = "'" . $text;
                    }
                    $safeRow[] = $text;
                }
                fputcsv($handle, $safeRow);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
