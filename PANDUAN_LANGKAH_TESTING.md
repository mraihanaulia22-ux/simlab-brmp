# Panduan Langkah Testing Aplikasi SIMLAB BRMP Lahan Rawa

Panduan ini dibuat sebagai **daftar cek (*checklist*) langkah demi langkah** untuk menuntun Anda atau client mencoba seluruh alur aplikasi **SIMLAB BRMP Lahan Rawa** dari awal sampai akhir.

---

## Tahap 0 — Persiapan Sebelum Mulai Testing

- [ ] Buka **XAMPP Control Panel** → klik **Start** pada **MySQL** (pastikan indikator berwarna hijau).
- [ ] Buka `http://localhost/phpmyadmin` → **Import** file **`database/brmp_sampel.sql`** *(lewati jika sudah pernah import)*.
- [ ] Pastikan file **`.env`** berisi:
  ```env
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=brmp_sampeldb
  DB_USERNAME=root
  DB_PASSWORD=
  ```
- [ ] Buka terminal di folder project, lalu jalankan:
  ```powershell
  php artisan serve
  ```
- [ ] Buka browser di alamat **`http://127.0.0.1:8000`**.

> **Info Akun Demo (password semuanya: `password`)**
> - Petugas Penerima: `petugas@brmp.test`
> - Analis / Verifikator: `analis@brmp.test`
> - Admin: `admin@brmp.test`

---

## Tahap 1 — Testing Alur Petugas Penerima (Loket)

**Tujuan:** Memastikan proses penerimaan sampel, validasi form, penomoran otomatis, dan cetak bukti penerimaan (`PDF #10`) berjalan benar.

1. [ ] Di halaman login, klik tombol cepat **Petugas** → klik **Masuk ke Sistem**.
2. [ ] Periksa **Dashboard**: pastikan tab default yang aktif adalah **Penerimaan Terbaru**.
3. [ ] Klik menu **Registrasi Sampel** → klik tombol **`+ Penerimaan Baru`**.
4. [ ] **Tes Validasi Form (Data Sampel Tidak Hilang):**
   - Biarkan dropdown *Pelanggan / Instansi* kosong (`-- Pilih Pelanggan --`).
   - Isi *Nama / Identitas Sampel*: `Tanah Tes Validasi`.
   - Centang minimal 1 parameter uji (misal `pH Tanah/Air`).
   - Pastikan **border, teks, dan ikon centang** berubah menjadi **hijau emerald**.
   - Klik **Simpan Penerimaan Sampel**.
   - **Cek hasil:** Muncul pesan *"Silakan pilih pelanggan terdaftar terlebih dahulu."* dan teks `Tanah Tes Validasi` + centang parameter **tetap ada** (tidak ter-reset).
5. [ ] **Tes Custom Dropdown:**
   - Klik dropdown *Pelanggan / Instansi* dan *Jenis Sampel*.
   - **Cek hasil:** Tampilan sudut membulat (*rounded*), animasi halus, latar putih bersih, dan hanya opsi yang dipilih yang berwarna hijau emerald.
6. [ ] **Tes Order 1 Jenis Sampel (Tanah):**
   - Pilih pelanggan **`Budi Santoso`**.
   - Pilih jenis **`Tanah (T)`**, isi nama sampel `Tanah Gambut Uji Coba`, jumlah `2`, satuan `kantong`.
   - Centang `pH Tanah/Air` dan `Nitrogen Total (N-Total)` → klik **Simpan Penerimaan Sampel**.
   - **Cek hasil:**
     - `No. Order` berformat **`T.03/Lab/BRMP-RAWA/12/2026`** *(angka bulan & tahun mengikuti tanggal terima)*.
     - `No. Lab` berformat **`004/2026`**.
7. [ ] **Tes Order Campuran (>1 Jenis Sampel dalam 1 PDF):**
   - Kembali ke **Registrasi Sampel** → **`+ Penerimaan Baru`**.
   - Pilih **`Siti Aminah`**.
   - Baris 1: Jenis **`Tanah (T)`**, nama `Tanah Blok B`, centang `pH Tanah/Air`.
   - Klik tombol **`+ Tambah Sampel`**.
   - Baris 2: Jenis **`Air (A)`**, nama `Air Kanal Blok B`, centang `Daya Hantar Listrik (DHL)`.
   - Klik **Simpan Penerimaan Sampel**.
   - **Cek hasil:**
     - `No. Order` otomatis memakai prefix **`L`** (campuran): **`L.04/Lab/BRMP-RAWA/12/2026`**.
     - Kedua sampel punya `No. Lab` berbeda (`005/2026` dan `006/2026`).
8. [ ] Klik tombol **Cetak Bukti Penerimaan Sampel (`PDF #10`)**.
   - **Cek hasil:** Terbuka **1 file PDF** berisi logo BRMP, `No. Order`, data pelanggan, dan **kedua sampel** dalam satu tabel.
9. [ ] **Cek Batasan Akses Petugas:**
   - Buka menu **Verifikasi & Status** → pastikan **tidak ada** tombol `Terima`, `Tolak`, `Mulai Uji`, atau `Selesai`.
   - Buka menu **Master Data** → pastikan hanya muncul tab **Pelanggan**.
10. [ ] Klik **Keluar** di bagian bawah sidebar.

---

## Tahap 2 — Testing Alur Analis / Verifikator (Ruang Lab)

**Tujuan:** Memastikan notifikasi masuk, proses terima/tolak fisik, dan pembaruan status pengujian berjalan sesuai urutan.

1. [ ] Login menggunakan tombol cepat **Analis**.
2. [ ] **Tes Dropdown Notifikasi:**
   - Klik **ikon lonceng** di pojok kanan atas.
   - **Cek hasil:** Muncul **dropdown** daftar sampel terbaru yang *Menunggu Verifikasi* (bukan langsung pindah halaman). Klik di luar dropdown untuk memastikan otomatis tertutup.
3. [ ] **Tes Verifikasi 1-Klik di Dashboard:**
   - Pada tab **Perlu Verifikasi**:
     - Klik **Terima** pada `Tanah Gambut Uji Coba`.
     - Klik **Tolak** pada `Air Kanal Blok B` (simulasi wadah bocor/tidak layak uji).
   - **Cek hasil:** Status langsung berubah tanpa pindah halaman, notifikasi toast muncul dengan ikon, dan angka badge di sidebar/lonceng berkurang.
4. [ ] **Tes Progres Pengujian di Menu Verifikasi & Status:**
   - Buka menu **Verifikasi & Status**.
   - Klik tab **Diterima** → klik **Mulai Uji** pada `Tanah Gambut Uji Coba`.
   - Klik tab **Diuji** → klik **Selesai** pada `Tanah Gambut Uji Coba`.
   - Klik tab **Selesai** → pastikan sampel tersebut sudah tampil di sana.
5. [ ] **Tes Akurasi Filter + Pencarian:**
   - Klik tab **Ditolak**, lalu ketik `Tanah Gambut` pada kolom pencarian dan klik **Cari**.
   - **Cek hasil:** Muncul *"Tidak ada sampel pada filter ini."* (data dari status *Selesai* tidak bocor).
6. [ ] **Cek Batasan Akses Analis:**
   - Buka menu **Registrasi Sampel** → pastikan **tidak ada** tombol **`+ Penerimaan Baru`**.
7. [ ] Klik **Keluar**.

---

## Tahap 3 — Testing Alur Admin (Master Data, Profil TTD & Laporan)

**Tujuan:** Memastikan pengaturan data referensi, tanda tangan digital, dan seluruh 7 laporan rekap berfungsi akurat.

1. [ ] Login menggunakan tombol cepat **Admin**.
2. [ ] **Tes Upload Tanda Tangan Digital:**
   - Klik **nama / avatar Admin** di pojok kanan atas → masuk ke **Profil & TTD**.
   - Pilih gambar tanda tangan (PNG/JPG, maks 1 MB) → klik **Simpan Perubahan**.
   - Buat 1 registrasi sampel baru sebagai Admin → cetak **PDF #10** → pastikan gambar tanda tangan muncul di kolom *Petugas Penerima Laboratorium*.
3. [ ] **Tes Master Data (4 Tab):**
   - Buka menu **Master Data**.
   - Pindah satu per satu tab **Pelanggan**, **Jenis Sampel**, **Jenis Pengujian**, dan **Petugas / User**.
   - Pastikan **6 kode jenis sampel** tampil sesuai Buku Induk: **`T`**, **`A`**, **`Tn`**, **`P`**, **`Pc`**, **`L`**.
   - Coba hapus jenis sampel **`Tanah (T)`** yang sudah dipakai → **Cek hasil:** sistem menolak menghapus agar riwayat transaksi aman.
4. [ ] **Tes Pusat Laporan (7 Modul):**
   - Buka menu **Laporan**.
   - Pastikan tampil **7 kartu laporan** (`#1`, `#2`, `#3`, `#5`, `#6`, `#7`, `#8`) dan **tidak ada** `#4` maupun `#9`.
   - Buka **Laporan #1 (Penerimaan Sampel)** → klik **Export PDF** dan **Export Excel (CSV)** → pastikan keduanya berhasil terunduh/terbuka rapi.
   - Buka **Laporan #7 (Aktivitas Petugas)** → pastikan angka *Diterima*, *Diverifikasi*, dan *Ditolak* sesuai dengan aksi pada Tahap 1 & 2.

---

## Tahap 4 — Testing Keamanan Dasar

1. [ ] Setelah **Keluar**, ketik langsung `http://127.0.0.1:8000/dashboard` di address bar browser.
   - **Cek hasil:** Otomatis diarahkan kembali ke halaman **`/login`**.
2. [ ] Di halaman login, masukkan password yang salah sebanyak **6 kali berturut-turut**.
   - **Cek hasil:** Muncul pembatasan sementara (*Too Many Requests*) untuk mencegah percobaan tebak password (*brute-force*).

---

## Masalah Umum & Solusi Cepat

| Kendala | Solusi |
| :--- | :--- |
| Error koneksi database (`Connection refused`) | Pastikan **MySQL** di XAMPP Control Panel sudah berstatus **Running (hijau)**. |
| Database `brmp_sampeldb` tidak ditemukan | Import file `database/brmp_sampel.sql` lewat `http://localhost/phpmyadmin`. |
| Dropdown/ikon terlihat masih versi lama | Tekan **`Ctrl + Shift + R`** di browser untuk *hard refresh*. |
| Menjalankan pengecekan otomatis developer | Jalankan `php artisan test` di terminal folder project. |
