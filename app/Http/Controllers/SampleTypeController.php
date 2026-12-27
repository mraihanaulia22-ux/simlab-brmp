<?php

namespace App\Http\Controllers;

use App\Models\SampleType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk mengelola data master Jenis Sampel (Tanah, Air, Tanaman, Pupuk, Lainnya).
 * Hanya dapat diakses oleh role Admin.
 */
class SampleTypeController extends Controller
{
    /**
     * Menampilkan seluruh daftar jenis sampel beserta jumlah pemakaiannya.
     */
    public function index(): View
    {
        $sampleTypes = SampleType::withCount('samples')->orderBy('name')->get();

        return view('sample-types.index', compact('sampleTypes'));
    }

    /**
     * Menyimpan jenis sampel baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        // Kode harus unik agar tidak ada jenis sampel yang ganda.
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:sample_types,code'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        SampleType::create([
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'is_active' => true,
        ]);

        return back()->with('success', 'Jenis sampel berhasil ditambahkan.');
    }

    /**
     * Memperbarui kode, nama, atau status aktif jenis sampel.
     */
    public function update(Request $request, SampleType $sampleType): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:sample_types,code,' . $sampleType->id],
            'name' => ['required', 'string', 'max:255'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $sampleType->update([
            'code' => strtoupper($data['code']),
            'name' => $data['name'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Jenis sampel berhasil diperbarui.');
    }

    /**
     * Menghapus jenis sampel (ditolak jika sudah pernah dipakai pada transaksi sampel).
     */
    public function destroy(SampleType $sampleType): RedirectResponse
    {
        if ($sampleType->samples()->exists()) {
            return back()->with('error', 'Jenis sampel tidak dapat dihapus karena sudah digunakan pada transaksi.');
        }

        $sampleType->delete();

        return back()->with('success', 'Jenis sampel berhasil dihapus.');
    }
}
