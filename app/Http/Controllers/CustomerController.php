<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Controller untuk mengelola data master Pelanggan / Instansi pengirim sampel (CRUD).
 */
class CustomerController extends Controller
{
    /**
     * Menampilkan daftar pelanggan lengkap dengan fitur pencarian.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        // Langkah 1: Siapkan query pelanggan beserta jumlah riwayat registrasinya.
        $query = Customer::query()->withCount('registrations');

        // Langkah 2: Jika kolom pencarian diisi, saring berdasarkan nama, instansi, atau nomor HP.
        if ($search !== '') {
            $query->where(function ($subQuery) use ($search) {
                $subQuery->where('name', 'like', "%{$search}%")
                    ->orWhere('institution', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        // Langkah 3: Urutkan dari yang terbaru dan tampilkan 10 data per halaman.
        $customers = $query->latest()->paginate(10)->withQueryString();

        return view('customers.index', compact('customers', 'search'));
    }

    /**
     * Menampilkan form tambah pelanggan baru.
     */
    public function create(): View
    {
        return view('customers.create');
    }

    /**
     * Menyimpan data pelanggan baru ke database.
     */
    public function store(Request $request): RedirectResponse
    {
        // Validasi input form sebelum disimpan ke tabel customers.
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
        ]);

        Customer::create($data);

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Menampilkan form edit untuk pelanggan tertentu.
     */
    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    /**
     * Memperbarui data pelanggan yang sudah ada.
     */
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'institution' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string'],
        ]);

        $customer->update($data);

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Menghapus pelanggan (ditolak jika sudah pernah menyerahkan sampel agar riwayat tetap utuh).
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        if ($customer->registrations()->exists()) {
            return back()->with('error', 'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat penerimaan sampel.');
        }

        $customer->delete();

        return redirect()->route('customers.index')->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
