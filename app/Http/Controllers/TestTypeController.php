<?php

namespace App\Http\Controllers;

use App\Models\TestType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk mengelola data master Jenis / Parameter Pengujian (pH, Kadar Air, N-Total, dll).
 * Hanya dapat diakses oleh role Admin.
 */
class TestTypeController extends Controller
{
    /**
     * Menampilkan seluruh daftar parameter pengujian beserta jumlah sampel yang memintanya.
     */
    public function index(): View
    {
        $testTypes = TestType::withCount('samples')
            ->orderBy('sort_order')
            ->orderBy('code')
            ->get();

        return view('test-types.index', compact('testTypes'));
    }

    /**
     * Menyimpan parameter pengujian baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:test_types,code'],
            'category' => ['nullable', 'in:tanah,air,pupuk,tanaman'],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:50'],
        ]);

        TestType::create([
            'code' => strtoupper($data['code']),
            'category' => $data['category'] ?? null,
            'sort_order' => (int) TestType::max('sort_order') + 1,
            'name' => $data['name'],
            'unit' => $data['unit'] ?? null,
            'is_active' => true,
        ]);

        return back()->with('success', 'Jenis pengujian berhasil ditambahkan.');
    }

    /**
     * Memperbarui data parameter pengujian yang sudah ada.
     */
    public function update(Request $request, TestType $testType): RedirectResponse
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:test_types,code,' . $testType->id],
            'category' => ['nullable', 'in:tanah,air,pupuk,tanaman'],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['nullable', 'string', 'max:50'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $testType->update([
            'code' => strtoupper($data['code']),
            'category' => $data['category'] ?? null,
            'name' => $data['name'],
            'unit' => $data['unit'] ?? null,
            'is_active' => $request->boolean('is_active'),
        ]);

        return back()->with('success', 'Jenis pengujian berhasil diperbarui.');
    }

    /**
     * Menghapus parameter pengujian (ditolak jika sudah pernah dipakai pada sampel).
     */
    public function destroy(TestType $testType): RedirectResponse
    {
        if ($testType->samples()->exists()) {
            return back()->with('error', 'Jenis pengujian tidak dapat dihapus karena sudah digunakan pada sampel.');
        }

        $testType->delete();

        return back()->with('success', 'Jenis pengujian berhasil dihapus.');
    }
}
