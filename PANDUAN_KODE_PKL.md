# Panduan Belajar Kode & Presentasi Sidang PKL
**Project:** SIMLAB BRMP Lahan Rawa (*Rancang Bangun Sistem Informasi Penerimaan dan Monitoring Sampel Berbasis Web pada Laboratorium Pengujian BRMP Lahan Rawa*)

Panduan ini ditulis dengan bahasa sederhana agar mudah dipelajari pemula dan siap dipakai saat menjelaskan aplikasi ke **client** maupun **dosen penguji**.

---

## 1. Konsep Utama: Alur MVC di Laravel
Setiap kali pengguna mengklik menu atau tombol di web, alurnya selalu sama:

```text
Browser (User klik URL)
   ↓
routes/web.php               (Mengarahkan URL ke Controller yang tepat)
   ↓
app/Http/Middleware/         (Cek: sudah login? role-nya boleh masuk?)
   ↓
app/Http/Controllers/        (Otak aplikasi: validasi input, olah data, panggil Model)
   ↓
app/Models/  ⇄  MySQL        (Mengambil & menyimpan data ke tabel database)
   ↓
resources/views/             (Menampilkan halaman HTML / Blade / PDF ke browser)
```

---

## 2. Daftar File Penting yang Wajib Dipahami

| File | Fungsi Singkat |
| :--- | :--- |
| `routes/web.php` | Daftar seluruh alamat URL aplikasi, termasuk pembagian hak akses per `role` dan pembatasan login (`throttle:5,1`). |
| `app/Http/Middleware/RoleMiddleware.php` | Penjaga akses: memastikan hanya role tertentu (`admin`, `petugas_penerima`, `analis`) yang bisa membuka halaman/aksi tertentu. |
| `app/Http/Controllers/AuthController.php` | Mengatur Login (verifikasi password bcrypt + regenerasi session) dan Logout. |
| `app/Http/Controllers/DashboardController.php` | Menghitung angka KPI, tren 7 hari terakhir, antrian verifikasi, dan penerimaan terbaru. |
| `app/Http/Controllers/SampleRegistrationController.php` | Menyimpan transaksi penerimaan sampel (banyak sampel + banyak parameter uji dalam 1 transaksi `DB::transaction`) & cetak **PDF #10**. |
| `app/Http/Controllers/SampleController.php` | Daftar sampel, filter tab status, verifikasi (`diterima`/`ditolak`), dan update status uji (`dalam_pengujian` → `selesai`). |
| `app/Http/Controllers/ReportController.php` | Menampilkan **7 laporan aktif** (#1, #2, #3, #5, #6, #7, #8) beserta export **PDF** dan **Excel (CSV)**. |
| `app/Http/Controllers/ProfileController.php` | Edit profil & upload gambar tanda tangan digital petugas (`public/uploads/signatures`). |
| `database/seeders/DatabaseSeeder.php` | Data awal otomatis (3 akun demo, 5 jenis sampel, 8 parameter uji, dan contoh transaksi). |

---

## 3. Penjelasan Relasi 8 Tabel Database

1. **`users`** — Data petugas login (`role`: `admin`, `petugas_penerima`, `analis`) + kolom `signature_image`.
2. **`customers`** — Data pelanggan atau instansi pengirim sampel.
3. **`sample_types`** — Master jenis sampel (`Tanah`, `Air`, `Tanaman`, `Pupuk`, `Lainnya`).
4. **`test_types`** — Master parameter pengujian (`pH`, `Kadar Air`, `N-Total`, `P2O5`, dll.).
5. **`sample_registrations`** — Header transaksi kedatangan sampel (`registration_number`, `customer_id`, `received_by`, `received_at`).
6. **`samples`** — Detail tiap sampel (`sample_code`, `sample_name`, `quantity`, `unit`, `status`, `verified_by`).
7. **`sample_tests`** — Tabel penghubung (*many-to-many*) antara `samples` dan `test_types`, karena 1 sampel bisa meminta lebih dari 1 parameter uji.
8. **`sample_activity_logs`** — Mencatat riwayat aksi petugas (`diterima_loket`, `diverifikasi`, `ditolak`, `mulai_uji`, `selesai`) untuk akurasi **Laporan #7 (Aktivitas Petugas)**.

---

## 4. Fitur Keamanan yang Sudah Diterapkan (Nilai Tambah saat Sidang!)

1. **CSRF Protection (`@csrf`)** — Setiap form pengubah data dilindungi token anti-pemalsuan request dari situs lain.
2. **Anti-SQL Injection** — Seluruh query memakai **Eloquent ORM** dengan parameter binding (tidak ada penggabungan input user langsung ke SQL/DB::raw).
3. **Anti-XSS** — Output teks di Blade memakai `{{ ... }}` yang otomatis menetralkan script HTML/JavaScript berbahaya.
4. **Password Hashing (bcrypt)** — Kata sandi tidak pernah disimpan dalam bentuk teks asli.
5. **Rate Limiting Login (`throttle:5,1`)** — Membatasi maksimal 5 percobaan login per menit per IP untuk mencegah serangan *brute-force*.
6. **Role-Based Access Control (RBAC)** — Dicek di server via `RoleMiddleware` (bukan sekadar menyembunyikan tombol di tampilan).
7. **Database Transaction (`DB::transaction`)** — Saat menyimpan registrasi banyak sampel atau update status + log, jika terjadi error di tengah jalan maka seluruh perubahan otomatis dibatalkan (*rollback*).
8. **Validasi Upload & CSV Formula Protection** — Upload tanda tangan dibatasi hanya gambar `png/jpg/jpeg` maks `1 MB`, dan export CSV menetralkan sel yang diawali `=`, `+`, `-`, `@`.

---

## 5. Contoh Pertanyaan Dosen & Jawaban Singkat

**T: Kenapa memilih Laravel dan MySQL?**
> *J: Karena Laravel menggunakan arsitektur MVC yang rapi, sudah memiliki fitur keamanan bawaan (CSRF, Auth, bcrypt, Eloquent ORM), dan mudah membuat laporan PDF dengan `barryvdh/laravel-dompdf`. MySQL via XAMPP mudah di-setup, mendukung relasi Foreign Key, dan ringan untuk skala laboratorium.*

**T: Mengapa perlu tabel `sample_tests` terpisah?**
> *J: Karena hubungan antara sampel dan jenis pengujian adalah **many-to-many**. Satu sampel tanah bisa meminta beberapa uji sekaligus (misal pH, N-Total, dan C-Organik), sehingga harus dinormalisasi dengan tabel pivot `sample_tests`.*

**T: Mengapa status `ditolak` masih ada padahal Laporan #4 tidak dipakai?**
> *J: Karena status `ditolak` tetap dibutuhkan oleh alur verifikasi laboratorium, **Laporan #3 (Status Sampel)**, dan **Laporan #7 (Aktivitas Petugas: diterima, diverifikasi, ditolak)**. Yang dihapus hanya halaman laporan khusus sampel ditolak (#4) dan laporan waktu penyelesaian (#9).*

**T: Bagaimana aplikasi mencegah data tersimpan setengah-setengah saat input banyak sampel?**
> *J: Kami membungkus proses simpan di `SampleRegistrationController@store` dengan `DB::transaction()`. Jika salah satu baris gagal disimpan, semua data pada transaksi tersebut otomatis di-rollback.*

**T: Bagaimana cara mencegah *SQL Injection* dan *XSS*?**
> *J: Untuk SQL Injection kami menggunakan Eloquent ORM (parameter binding) dan validasi input pada setiap controller. Untuk XSS kami menampilkan data menggunakan sintaks Blade `{{ ... }}` yang otomatis melakukan escaping.*

---

## 6. Urutan Belajar Kode dari Nol (Untuk Pemula)

Jika ingin mengajarkan kode project ini ke client dari nol, buka file dengan urutan berikut:
1. **`routes/web.php`** — lihat daftar semua alamat URL dan role yang boleh mengaksesnya.
2. **`database/migrations/2026_12_24_*.php`** — kenali 8 tabel database dan kolom-kolomnya.
3. **`app/Models/*.php`** — pahami relasi antar tabel (`hasMany`, `belongsTo`, `belongsToMany`).
4. **`app/Http/Controllers/AuthController.php`** & **`RoleMiddleware.php`** — pahami alur login dan penjaga akses.
5. **`app/Http/Controllers/SampleRegistrationController.php`** — pahami cara simpan multi-sampel & cetak PDF #10.
6. **`app/Http/Controllers/SampleController.php`** — pahami alur verifikasi & perubahan status sampel.
7. **`app/Http/Controllers/ReportController.php`** — pahami cara membuat 7 laporan & export PDF/CSV.
8. **`resources/views/layouts/app.blade.php`** & **`dashboard.blade.php`** — pahami cara data ditampilkan ke HTML & grafik.

---

## 7. Kamus Istilah Penting (Laravel & PHP)

| Istilah / Sintaks | Arti Sederhana |
| :--- | :--- |
| `@csrf` | Token keamanan wajib di dalam `<form>` agar tidak bisa dipalsukan dari website lain. |
| `{{ $nama }}` | Menampilkan isi variabel `$nama` ke HTML secara aman (otomatis mencegah XSS). |
| `@foreach ... @endforeach` | Perulangan untuk menampilkan setiap baris data (misal: semua sampel di tabel). |
| `compact('rows', 'start')` | Cara singkat mengirim variabel `$rows` dan `$start` dari Controller ke file View (Blade). |
| `nullable` | Boleh kosong (tidak wajib diisi). |
| `unique` | Tidak boleh ada dua data yang sama (contoh: email user & nomor registrasi). |
| `cascadeOnDelete()` | Jika data induk dihapus, data anak ikut terhapus otomatis. |
| `restrictOnDelete()` | Data induk **dilarang** dihapus selama masih dipakai oleh data anak. |
| `nullOnDelete()` | Jika data induk dihapus, kolom relasi di tabel anak diubah menjadi kosong (`NULL`). |
| `DB::transaction()` | Jika ada 1 proses gagal di tengah jalan, semua simpan/ubah sebelumnya otomatis dibatalkan (*rollback*). |
| `with([...])` | *Eager loading*: mengambil data relasi sekaligus agar query database lebih cepat. |
