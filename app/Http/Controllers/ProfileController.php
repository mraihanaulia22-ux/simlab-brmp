<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

/**
 * Controller untuk mengubah nama, kata sandi, dan gambar tanda tangan digital petugas.
 */
class ProfileController extends Controller
{
    /**
     * Menampilkan halaman edit profil milik user yang sedang login.
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    /**
     * Menyimpan perubahan profil dan upload tanda tangan (untuk Bukti Penerimaan Sampel #10).
     */
    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        // Langkah 1: Validasi input (batasi upload hanya gambar PNG/JPG maks 1 MB).
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
            'signature_image' => ['nullable', 'image', 'mimes:png,jpg,jpeg', 'max:1024'],
        ]);

        // Langkah 2: Perbarui nama dan kata sandi (jika diisi).
        $user->name = $data['name'];

        if (! empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        // Langkah 3: Jika ada file tanda tangan baru, hapus file lama lalu simpan dengan nama unik.
        if ($request->hasFile('signature_image')) {
            $dir = public_path('uploads/signatures');
            File::ensureDirectoryExists($dir);

            if ($user->signature_image && File::exists(public_path($user->signature_image))) {
                File::delete(public_path($user->signature_image));
            }

            $extension = $request->file('signature_image')->extension();
            $filename = 'sig_' . $user->id . '_' . time() . '.' . $extension;
            $request->file('signature_image')->move($dir, $filename);

            $user->signature_image = 'uploads/signatures/' . $filename;
        }

        $user->save();

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
