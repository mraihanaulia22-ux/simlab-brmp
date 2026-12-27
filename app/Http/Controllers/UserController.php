<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * Controller untuk mengelola akun Petugas / User (Admin, Petugas Penerima, Analis).
 * Hanya dapat diakses oleh role Admin.
 */
class UserController extends Controller
{
    /**
     * Menampilkan seluruh daftar akun petugas diurutkan berdasarkan nama.
     */
    public function index(): View
    {
        $users = User::orderBy('name')->get();

        return view('users.index', compact('users'));
    }

    /**
     * Menyimpan akun petugas baru dengan password terenkripsi (bcrypt).
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return back()->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    /**
     * Memperbarui nama, email, role, atau password petugas (jika diisi).
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->role = $data['role'];

        // Password hanya diubah jika admin mengisi kolom password baru.
        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();

        return back()->with('success', 'Akun petugas berhasil diperbarui.');
    }

    /**
     * Menghapus akun petugas (dicegah jika akun sendiri atau sudah punya riwayat transaksi).
     */
    public function destroy(Request $request, User $user): RedirectResponse
    {
        // Cegah admin menghapus akun yang sedang ia pakai login.
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        // Cegah penghapusan jika petugas sudah tercatat di penerimaan atau log aktivitas.
        if ($user->receivedRegistrations()->exists() || $user->activityLogs()->exists()) {
            return back()->with('error', 'Petugas tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $user->delete();

        return back()->with('success', 'Akun petugas berhasil dihapus.');
    }
}
