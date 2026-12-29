<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Sample;
use App\Models\SampleActivityLog;
use App\Models\SampleRegistration;
use App\Models\SampleType;
use App\Models\TestType;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Controller untuk transaksi penerimaan sampel dan cetak Bukti Penerimaan Sampel (PDF #10).
 *
 * Format penomoran mengikuti Buku Induk Registrasi Sampel BRMP Lahan Rawa:
 * - No. Order (registration_number): {KODE}.{NO_URUT}/Lab/BRMP-RAWA/{BULAN}/{TAHUN}
 *   Contoh: T.01/Lab/BRMP-RAWA/12/2026 (jika 1 order campuran >1 jenis sampel, pakai kode L).
 * - No. Lab (sample_code): {NO_URUT}/{TAHUN}
 *   Contoh: 001/2026, 002/2026, ... (otomatis reset ke 001 saat ganti tahun).
 */
class SampleRegistrationController extends Controller
{
    /**
     * Menampilkan daftar registrasi penerimaan sampel beserta pencarian.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        $query = SampleRegistration::with(['customer', 'receiver', 'samples']);

        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('registration_number', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($search) {
                        $customerQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('institution', 'like', "%{$search}%");
                    });
            });
        }

        $registrations = $query->latest('received_at')->paginate(10)->withQueryString();

        return view('registrations.index', compact('registrations', 'search'));
    }

    /**
     * Menampilkan form input penerimaan sampel baru.
     */
    public function create(): View
    {
        $customers = Customer::orderBy('name')->get();
        $sampleTypes = SampleType::where('is_active', true)->orderBy('name')->get();
        $testTypes = TestType::where('is_active', true)->orderBy('sort_order')->orderBy('code')->get();

        return view('registrations.create', compact('customers', 'sampleTypes', 'testTypes'));
    }

    /**
     * Menyimpan transaksi penerimaan sampel baru (mendukung banyak sampel & banyak parameter uji).
     */
    public function store(Request $request): RedirectResponse
    {
        // Bersihkan titik pemisah ribuan pada input biaya (misal: "100.000" -> "100000") sebelum validasi.
        if (is_array($request->input('samples'))) {
            $cleanedSamples = collect($request->input('samples'))->map(function ($item) {
                if (isset($item['price']) && $item['price'] !== null && $item['price'] !== '') {
                    $digits = preg_replace('/\D/', '', (string) $item['price']);
                    $item['price'] = $digits === '' ? null : $digits;
                }
                return $item;
            })->all();
            $request->merge(['samples' => $cleanedSamples]);
        }

        // Langkah 1: Validasi seluruh input form agar data yang masuk benar dan aman.
        $validated = $request->validate([
            'customer_mode' => ['required', 'in:existing,new'],
            'customer_id' => ['required_if:customer_mode,existing', 'nullable', 'exists:customers,id'],
            'new_customer_name' => ['required_if:customer_mode,new', 'nullable', 'string', 'max:255'],
            'new_customer_institution' => ['nullable', 'string', 'max:255'],
            'new_customer_phone' => ['nullable', 'string', 'max:30'],
            'new_customer_address' => ['nullable', 'string'],
            'received_at' => ['required', 'date'],
            'project_title' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
            'samples' => ['required', 'array', 'min:1'],
            'samples.*.sample_type_id' => ['required', 'exists:sample_types,id'],
            'samples.*.customer_sample_code' => ['nullable', 'string', 'max:100'],
            'samples.*.sample_name' => ['required', 'string', 'max:255'],
            'samples.*.quantity' => ['required', 'integer', 'min:1'],
            'samples.*.unit' => ['required', 'string', 'max:30'],
            'samples.*.weight_grams' => ['nullable', 'numeric', 'min:0'],
            'samples.*.packaging' => ['nullable', 'string', 'max:50'],
            'samples.*.condition' => ['nullable', 'string', 'max:50'],
            'samples.*.origin_village' => ['nullable', 'string', 'max:100'],
            'samples.*.origin_district' => ['nullable', 'string', 'max:100'],
            'samples.*.origin_regency' => ['nullable', 'string', 'max:100'],
            'samples.*.origin_province' => ['nullable', 'string', 'max:100'],
            'samples.*.origin_gps' => ['nullable', 'string', 'max:100'],
            'samples.*.price' => ['nullable', 'integer', 'min:0'],
            'samples.*.test_types' => ['required', 'array', 'min:1'],
            'samples.*.test_types.*' => ['exists:test_types,id'],
        ], [
            'customer_id.required_if' => 'Silakan pilih pelanggan terdaftar terlebih dahulu.',
            'customer_id.exists' => 'Pelanggan yang dipilih tidak ditemukan.',
            'new_customer_name.required_if' => 'Nama pelanggan baru wajib diisi.',
            'received_at.required' => 'Tanggal dan jam penerimaan wajib diisi.',
            'received_at.date' => 'Format tanggal dan jam penerimaan tidak valid.',
            'samples.required' => 'Minimal harus ada 1 sampel yang didaftarkan.',
            'samples.*.sample_type_id.required' => 'Jenis sampel wajib dipilih.',
            'samples.*.sample_name.required' => 'Nama / identitas sampel wajib diisi.',
            'samples.*.quantity.required' => 'Jumlah sampel wajib diisi.',
            'samples.*.quantity.min' => 'Jumlah sampel minimal 1.',
            'samples.*.unit.required' => 'Satuan sampel wajib diisi.',
            'samples.*.price.integer' => 'Biaya sampel harus berupa angka bulat (tanpa titik/koma).',
            'samples.*.price.min' => 'Biaya sampel tidak boleh bernilai negatif.',
            'samples.*.test_types.required' => 'Setiap sampel minimal harus memilih 1 jenis pengujian.',
        ]);

        // Langkah 2: Gunakan DB::transaction agar jika ada 1 gagal, semua perubahan dibatalkan otomatis.
        $registration = DB::transaction(function () use ($validated, $request) {
            // 2a. Tentukan ID pelanggan (ambil lama atau buat pelanggan baru).
            $customerId = $validated['customer_id'] ?? null;

            if ($validated['customer_mode'] === 'new') {
                $customer = Customer::create([
                    'name' => $validated['new_customer_name'],
                    'institution' => $validated['new_customer_institution'] ?? null,
                    'phone' => $validated['new_customer_phone'] ?? null,
                    'address' => $validated['new_customer_address'] ?? null,
                ]);
                $customerId = $customer->id;
            }

            // Ambil bulan & tahun dari tanggal penerimaan.
            $receivedDate = Carbon::parse($validated['received_at']);
            $month = $receivedDate->format('m');
            $year = $receivedDate->format('Y');

            // 2b. Tentukan prefix kode jenis untuk No. Order.
            //     Jika semua sampel sejenis -> pakai kode jenis tersebut (T, A, Tn, P, Pc, atau L).
            //     Jika campuran (>1 jenis sampel) -> pakai kode L (Lainnya/Campuran).
            $uniqueTypeIds = collect($validated['samples'])->pluck('sample_type_id')->unique();
            $orderPrefix = 'L';
            if ($uniqueTypeIds->count() === 1) {
                $firstType = SampleType::find($uniqueTypeIds->first());
                $orderPrefix = $firstType ? $firstType->code : 'L';
            }

            // 2c. Cari nomor urut No. Order tertinggi pada tahun yang sama (lintas jenis sampel).
            $existingOrders = SampleRegistration::where('registration_number', 'like', "%/Lab/BRMP-RAWA/%/{$year}")
                ->pluck('registration_number');

            $maxOrderSeq = 0;
            foreach ($existingOrders as $existingNumber) {
                if (preg_match('/\.(\d+)\/Lab\/BRMP-RAWA\//', $existingNumber, $matches)) {
                    $num = (int) $matches[1];
                    if ($num > $maxOrderSeq) {
                        $maxOrderSeq = $num;
                    }
                }
            }

            $nextOrderNumber = str_pad((string) ($maxOrderSeq + 1), 2, '0', STR_PAD_LEFT);
            $regNumber = "{$orderPrefix}.{$nextOrderNumber}/Lab/BRMP-RAWA/{$month}/{$year}";

            // 2d. Hitung total biaya dari seluruh baris sampel dan simpan header transaksi penerimaan.
            $totalPrice = collect($validated['samples'])->sum(fn ($item) => (int) ($item['price'] ?? 0));

            $registration = SampleRegistration::create([
                'registration_number' => $regNumber,
                'customer_id' => $customerId,
                'received_by' => $request->user()->id,
                'received_at' => $validated['received_at'],
                'project_title' => $validated['project_title'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'total_price' => $totalPrice,
                'payment_status' => 'belum_bayar',
                'paid_amount' => 0,
            ]);

            // 2e. Cari nomor urut No. Lab tertinggi pada tahun yang sama (format bertahun: 001/2026).
            $existingSampleCodes = Sample::where('sample_code', 'like', "%/{$year}")
                ->pluck('sample_code');

            $maxSampleSeq = 0;
            foreach ($existingSampleCodes as $existingCode) {
                if (preg_match('/^(\d+)\/' . $year . '$/', $existingCode, $matches)) {
                    $num = (int) $matches[1];
                    if ($num > $maxSampleSeq) {
                        $maxSampleSeq = $num;
                    }
                }
            }
            $sampleSeq = $maxSampleSeq + 1;

            // 2f. Simpan setiap baris sampel, relasi parameter uji, dan log aktivitas loket.
            foreach ($validated['samples'] as $item) {
                $sampleCode = str_pad((string) $sampleSeq, 3, '0', STR_PAD_LEFT) . "/{$year}";
                $sampleSeq++;

                $sample = Sample::create([
                    'registration_id' => $registration->id,
                    'sample_type_id' => $item['sample_type_id'],
                    'sample_code' => $sampleCode,
                    'customer_sample_code' => $item['customer_sample_code'] ?? null,
                    'sample_name' => $item['sample_name'],
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'],
                    'weight_grams' => isset($item['weight_grams']) && $item['weight_grams'] !== '' ? (float) $item['weight_grams'] : null,
                    'packaging' => $item['packaging'] ?? null,
                    'condition' => $item['condition'] ?? null,
                    'origin_village' => $item['origin_village'] ?? null,
                    'origin_district' => $item['origin_district'] ?? null,
                    'origin_regency' => $item['origin_regency'] ?? null,
                    'origin_province' => $item['origin_province'] ?? null,
                    'origin_gps' => $item['origin_gps'] ?? null,
                    'price' => isset($item['price']) && $item['price'] !== '' ? (int) $item['price'] : null,
                    'status' => 'menunggu_verifikasi',
                ]);

                // Simpan relasi many-to-many ke tabel sample_tests.
                $sample->testTypes()->sync($item['test_types']);

                // Catat aktivitas petugas penerima untuk Laporan #7 (Aktivitas Petugas).
                SampleActivityLog::create([
                    'sample_id' => $sample->id,
                    'user_id' => $request->user()->id,
                    'action' => 'diterima_loket',
                    'action_at' => $validated['received_at'],
                ]);
            }

            return $registration;
        });

        // Langkah 3: Arahkan ke halaman detail registrasi (siap cetak Bukti Penerimaan PDF #10).
        return redirect()
            ->route('registrations.show', $registration)
            ->with('success', 'Registrasi sampel berhasil disimpan dengan No. Order ' . $registration->registration_number);
    }

    /**
     * Menampilkan halaman detail 1 registrasi penerimaan beserta seluruh sampelnya.
     */
    public function show(SampleRegistration $registration): View
    {
        $registration->load(['customer', 'receiver', 'samples.sampleType', 'samples.testTypes', 'samples.verifier']);

        return view('registrations.show', compact('registration'));
    }

    /**
     * Memperbarui status & nominal pembayaran manual pada 1 registrasi penerimaan.
     */
    public function updatePayment(Request $request, SampleRegistration $registration): RedirectResponse
    {
        // Bersihkan titik pemisah ribuan pada input nominal dibayar sebelum validasi.
        if ($request->filled('paid_amount')) {
            $digits = preg_replace('/\D/', '', (string) $request->input('paid_amount'));
            $request->merge(['paid_amount' => $digits === '' ? 0 : $digits]);
        }

        $validated = $request->validate([
            'payment_status' => ['required', 'in:belum_bayar,dp,lunas'],
            'paid_amount' => ['nullable', 'integer', 'min:0'],
            'paid_at' => ['nullable', 'date'],
            'analysis_completed_at' => ['nullable', 'date'],
            'lhu_received_at' => ['nullable', 'date'],
            'payment_notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'payment_status.required' => 'Status pembayaran wajib dipilih.',
            'payment_status.in' => 'Status pembayaran tidak valid.',
            'paid_amount.integer' => 'Nominal dibayar harus berupa angka bulat.',
            'paid_amount.min' => 'Nominal dibayar tidak boleh negatif.',
            'paid_at.date' => 'Format tanggal pembayaran tidak valid.',
            'analysis_completed_at.date' => 'Format tanggal selesai analisis tidak valid.',
            'lhu_received_at.date' => 'Format tanggal penerimaan LHU tidak valid.',
        ]);

        $paidAmount = (int) ($validated['paid_amount'] ?? 0);
        if ($validated['payment_status'] === 'belum_bayar') {
            $paidAmount = 0;
        } elseif ($validated['payment_status'] === 'lunas' && $paidAmount === 0 && $registration->total_price > 0) {
            $paidAmount = $registration->total_price;
        }

        $registration->update([
            'payment_status' => $validated['payment_status'],
            'paid_amount' => $paidAmount,
            'paid_at' => $validated['payment_status'] === 'belum_bayar'
                ? null
                : ($validated['paid_at'] ?? now()),
            'analysis_completed_at' => $validated['analysis_completed_at'] ?? null,
            'lhu_received_at' => $validated['lhu_received_at'] ?? null,
            'payment_notes' => $validated['payment_notes'] ?? null,
        ]);

        return back()->with('success', 'Status pembayaran berhasil diperbarui.');
    }

    /**
     * Mencetak dokumen Laporan #10: Bukti Penerimaan Sampel dalam format PDF.
     */
    public function receiptPdf(SampleRegistration $registration): Response
    {
        $registration->load(['customer', 'receiver', 'samples.sampleType', 'samples.testTypes']);

        $pdf = Pdf::loadView('pdf.receipt', compact('registration'))
            ->setPaper('a4', 'portrait');

        // Ganti karakter "/" menjadi "-" agar aman sebagai nama file PDF saat diunduh.
        $safeOrderNumber = str_replace('/', '-', $registration->registration_number);
        $filename = 'Bukti-Penerimaan-' . $safeOrderNumber . '.pdf';

        return $pdf->stream($filename);
    }
}
