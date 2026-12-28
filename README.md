# SIMLAB BRMP Lahan Rawa

**Sistem Informasi Penerimaan dan Monitoring Sampel Berbasis Web pada Laboratorium Pengujian BRMP Lahan Rawa**

Dibangun menggunakan **Laravel 12**, **MySQL (XAMPP)**, **Tailwind CSS**, **Chart.js**, dan **DomPDF**.
Laporan yang didukung: **8 laporan aktif** (`#1`, `#2`, `#3`, `#5`, `#6`, `#7`, `#8`, dan Bukti Penerimaan Sampel `#10`). Laporan `#4` dan `#9` tidak digunakan sesuai kebutuhan client.

---

## 1. Cara Menjalankan Project di Komputer (XAMPP)

1. Buka **XAMPP Control Panel** → klik **Start** pada **MySQL**.
2. Pilih **salah satu** cara menyiapkan database **`brmp_sampeldb`**:
   - **Cara A (Paling Mudah via phpMyAdmin):**
     1. Buka `http://localhost/phpmyadmin`.
     2. Klik tab **Import** → pilih file **`database/brmp_sampel.sql`** → klik **Go / Import**.
   - **Cara B (Via Terminal Laravel):**
     1. Buat database kosong bernama `brmp_sampeldb` di phpMyAdmin.
     2. Jalankan perintah:
        ```powershell
        php artisan migrate --seed
        ```
3. Pastikan konfigurasi database di file **`.env`** sudah sesuai:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=brmp_sampeldb
   DB_USERNAME=root
   DB_PASSWORD=
   ```
4. Jalankan server aplikasi:
   ```powershell
   php artisan serve
   ```
5. Buka browser di **`http://127.0.0.1:8000`**.

---

## 2. Akun Demo untuk Testing

Semua akun menggunakan kata sandi yang sama: **`password`**

| Role | Email | Tugas Utama |
| :--- | :--- | :--- |
| **Admin** | `admin@brmp.test` | Kelola Master Data, Akun Petugas, Profil/TTD, Laporan, dan backup operasional |
| **Petugas Penerima** | `petugas@brmp.test` | Input penerimaan sampel di loket & cetak Bukti Penerimaan Sampel (PDF `#10`) |
| **Analis / Verifikator** | `analis@brmp.test` | Verifikasi sampel (`Terima`/`Tolak`) & update status pengujian (`Mulai Uji` → `Selesai`) |

*(Di halaman login tersedia tombol akses cepat **Admin**, **Petugas**, dan **Analis**.)*

---

## 3. Panduan & Langkah Testing untuk Client (Beserta Alasannya)

### Skenario A — Login sebagai **Petugas Penerima** (`petugas@brmp.test`)
| Langkah Testing | Hasil yang Diharapkan | Kenapa Ini Di-testing? |
| :--- | :--- | :--- |
| 1. Klik tombol cepat **Petugas** → **Masuk ke Sistem**. | Masuk ke Dashboard dengan tab default **Penerimaan Terbaru**. | Memastikan login berfungsi dan tampilan awal sesuai tugas loket. |
| 2. Buka **Registrasi Sampel** → **`+ Penerimaan Baru`**. Coba langsung klik **Simpan** tanpa memilih pelanggan, padahal sudah mengisi 1 baris sampel. | Muncul pesan Bahasa Indonesia *"Silakan pilih pelanggan terdaftar terlebih dahulu."*, dan **data sampel yang sudah diketik tidak hilang**. | Memastikan validasi mudah dipahami dan petugas tidak perlu mengetik ulang sampel jika lupa memilih pelanggan. |
| 3. Pilih **Pelanggan** → isi 1 sampel jenis **Tanah (`T`)** → centang beberapa parameter uji (cek **ikon centang berubah hijau**) → **Simpan**. | **`No. Order`** otomatis berformat **`T.03/Lab/BRMP-RAWA/12/2026`** dan **`No. Lab`** **`004/2026`**. | Memastikan format penomoran otomatis sesuai Buku Induk BRMP Lahan Rawa dan tidak perlu diketik manual. |
| 4. Buat registrasi baru lagi dengan **`+ Tambah Sampel`**: Sampel 1 **Tanah (`T`)**, Sampel 2 **Air (`A`)** → **Simpan**. | **`No. Order`** otomatis memakai prefix **`L`** (campuran), kedua sampel punya `No. Lab` berbeda (`005/2026`, `006/2026`). | Memastikan 1 pelanggan yang menyerahkan banyak sampel sekaligus tetap masuk dalam 1 order yang rapi. |
| 5. Klik **Cetak Bukti Penerimaan Sampel (`PDF #10`)**. | Terbuka 1 file PDF berisi logo BRMP, `No. Order`, `No. Lab`, dan **seluruh sampel** dalam 1 tabel. | Memastikan tanda terima resmi untuk pelanggan tercetak lengkap dan benar. |
| 6. Buka menu **Verifikasi & Status** dan **Master Data**. | Tidak ada tombol `Terima/Tolak/Mulai Uji/Selesai`, dan di Master Data hanya tampil tab **Pelanggan**. | Memastikan petugas loket tidak bisa memverifikasi sampel atau mengubah master data/user milik admin. |

---

### Skenario B — Login sebagai **Analis / Verifikator** (`analis@brmp.test`)
| Langkah Testing | Hasil yang Diharapkan | Kenapa Ini Di-testing? |
| :--- | :--- | :--- |
| 1. Klik **ikon lonceng notifikasi** di pojok kanan atas. | Muncul **dropdown** daftar sampel terbaru yang berstatus *Menunggu Verifikasi* (bukan langsung pindah halaman). | Memastikan analis langsung tahu ada sampel baru masuk tanpa mengganggu halaman yang sedang dibuka. |
| 2. Di **Dashboard** (tab **Perlu Verifikasi**), klik **Terima** pada 1 sampel dan **Tolak** pada 1 sampel lain. | Status berubah seketika hanya dengan 1 klik tanpa pindah halaman; angka badge notifikasi berkurang. | Memastikan verifikasi fisik sampel (layak / tidak layak uji) cepat dan praktis dipakai sehari-hari. |
| 3. Buka **Verifikasi & Status** → klik tab **Diterima** → klik **Mulai Uji**. | Sampel pindah ke tab **Diuji** (`Dalam Pengujian`). | Memastikan alur status terkontrol berurutan (`Menunggu Verifikasi` → `Diterima` → `Dalam Pengujian`). |
| 4. Klik tab **Diuji** → klik **Selesai**. | Sampel pindah ke tab **Selesai** dan grafik/persentase selesai di Dashboard bertambah. | Memastikan progres akhir pengujian tercatat dan langsung tercermin pada monitoring dashboard. |
| 5. Ketik nama sampel yang berstatus *Selesai* pada kolom pencarian saat berada di tab **Ditolak**. | Data tidak muncul (*Tidak ada sampel pada filter ini.*). | Memastikan filter status dan pencarian bekerja akurat dan tidak membocorkan data status lain. |

---

### Skenario C — Login sebagai **Admin** (`admin@brmp.test`)
| Langkah Testing | Hasil yang Diharapkan | Kenapa Ini Di-testing? |
| :--- | :--- | :--- |
| 1. Klik **nama/avatar di kanan atas** → **Profil & TTD** → upload gambar tanda tangan PNG/JPG (maks 1 MB) → **Simpan**. | Tanda tangan tersimpan dan otomatis tampil saat mencetak **PDF `#10`** untuk registrasi yang diterima akun tersebut. | Memastikan tanda tangan digital petugas bisa dipasang langsung pada bukti penerimaan PDF. |
| 2. Buka **Master Data** → cek 4 tab (**Pelanggan**, **Jenis Sampel**, **Jenis Pengujian**, **Petugas / User**). | Tampil 6 kode jenis sampel sesuai Buku Induk (`T`, `A`, `Tn`, `P`, `Pc`, `L`) dan admin bisa menambah/mengedit data. | Memastikan admin dapat memperbarui data referensi laboratorium tanpa mengubah kode program. |
| 3. Coba hapus jenis sampel / pelanggan yang sudah dipakai transaksi. | Sistem menolak penghapusan dengan pesan yang jelas. | Memastikan riwayat transaksi lama dan laporan tidak rusak akibat data induk terhapus. |
| 4. Buka **Laporan** (**Pusat Laporan**) → pastikan tampil **7 kartu laporan** (`#1`, `#2`, `#3`, `#5`, `#6`, `#7`, `#8`). | Tidak ada laporan `#4` dan `#9`. Semua laporan bisa difilter tanggal serta di-**Export PDF** dan **Export Excel (CSV)**. | Memastikan seluruh kebutuhan laporan dari dokumen client tersedia dan bisa diunduh. |
| 5. Buka **Laporan #7 (Aktivitas Petugas)**. | Jumlah *Diterima*, *Diverifikasi*, dan *Ditolak* sesuai dengan aksi yang dilakukan pada Skenario A & B. | Memastikan log aktivitas otomatis benar-benar akurat untuk evaluasi kinerja petugas. |

---

### Skenario D — Testing Keamanan Dasar
| Langkah Testing | Hasil yang Diharapkan | Kenapa Ini Di-testing? |
| :--- | :--- | :--- |
| 1. Setelah **Keluar**, coba buka `http://127.0.0.1:8000/dashboard` langsung di address bar. | Otomatis diarahkan kembali ke halaman **`/login`**. | Memastikan orang yang belum login tidak bisa membuka data internal laboratorium. |
| 2. Coba salah memasukkan password di halaman login sebanyak **6 kali berturut-turut**. | Muncul pembatasan sementara (*Too Many Requests* / `throttle:5,1`). | Mencegah serangan tebak password (*brute-force*). |

---

## 4. Testing Otomatis (Untuk Developer / Sidang PKL)

Untuk menjalankan seluruh pengecekan otomatis (autentikasi, hak akses role, alur status, penomoran `No. Order`/`No. Lab`, validasi form, cetak PDF `#10`, dan 7 laporan PDF/CSV):

```powershell
php artisan test
```

## 5. Panduan Tambahan Kode
- Dokumentasi penjelasan alur MVC, relasi 8 tabel database, dan contoh tanya-jawab dosen penguji tersedia di **`PANDUAN_KODE_PKL.md`**.
