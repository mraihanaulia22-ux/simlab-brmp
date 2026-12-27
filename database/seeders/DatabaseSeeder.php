<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Sample;
use App\Models\SampleActivityLog;
use App\Models\SampleRegistration;
use App\Models\SampleType;
use App\Models\TestType;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Seeder awal untuk mengisi data demo otomatis saat menjalankan:
 * php artisan migrate --seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // =========================================================================
        // 1. Buat 3 Akun Demo (Admin, Petugas Penerima, Analis / Verifikator)
        //    Password semuanya: password
        // =========================================================================
        $admin = User::updateOrCreate(
            ['email' => 'admin@brmp.test'],
            [
                'name' => 'Admin Laboratorium',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        $petugas = User::updateOrCreate(
            ['email' => 'petugas@brmp.test'],
            [
                'name' => 'Petugas Penerima Loket',
                'password' => Hash::make('password'),
                'role' => 'petugas_penerima',
            ]
        );

        $analis = User::updateOrCreate(
            ['email' => 'analis@brmp.test'],
            [
                'name' => 'Analis Lab Pengujian',
                'password' => Hash::make('password'),
                'role' => 'analis',
            ]
        );

        // =========================================================================
        // 2. Data Master Jenis Sampel (sesuai Buku Induk BRMP Lahan Rawa)
        //    Kode Po digabung ke Pc (Pupuk Organik Cair).
        // =========================================================================
        $sampleTypes = [
            ['code' => 'T', 'name' => 'Tanah'],
            ['code' => 'A', 'name' => 'Air'],
            ['code' => 'Tn', 'name' => 'Tanaman'],
            ['code' => 'P', 'name' => 'Pupuk'],
            ['code' => 'Pc', 'name' => 'Pupuk Organik Cair'],
            ['code' => 'L', 'name' => 'Lainnya'],
        ];

        foreach ($sampleTypes as $type) {
            SampleType::updateOrCreate(
                ['code' => $type['code']],
                ['name' => $type['name'], 'is_active' => true]
            );
        }

        // =========================================================================
        // 3. Data Master Jenis / Parameter Pengujian
        // =========================================================================
        $testTypes = [
            ['code' => 'PH', 'name' => 'pH Tanah/Air', 'unit' => 'pH'],
            ['code' => 'KA', 'name' => 'Kadar Air', 'unit' => '%'],
            ['code' => 'NTOT', 'name' => 'Nitrogen Total (N-Total)', 'unit' => '%'],
            ['code' => 'P2O5', 'name' => 'Fosfor (P2O5)', 'unit' => 'ppm'],
            ['code' => 'K2O', 'name' => 'Kalium (K2O)', 'unit' => 'ppm'],
            ['code' => 'CORG', 'name' => 'C-Organik', 'unit' => '%'],
            ['code' => 'DHL', 'name' => 'Daya Hantar Listrik (DHL)', 'unit' => 'mS/cm'],
            ['code' => 'FE', 'name' => 'Besi (Fe)', 'unit' => 'ppm'],
        ];

        foreach ($testTypes as $test) {
            TestType::updateOrCreate(
                ['code' => $test['code']],
                ['name' => $test['name'], 'unit' => $test['unit'], 'is_active' => true]
            );
        }

        // =========================================================================
        // 4. Contoh Data Pelanggan
        // =========================================================================
        $customer1 = Customer::firstOrCreate(
            ['name' => 'Budi Santoso'],
            [
                'institution' => 'Kelompok Tani Rawa Makmur',
                'phone' => '081234567890',
                'email' => 'rawamakmur@example.com',
                'address' => 'Banjarbaru, Kalimantan Selatan',
            ]
        );

        $customer2 = Customer::firstOrCreate(
            ['name' => 'Siti Aminah'],
            [
                'institution' => 'Dinas Pertanian Kab. Banjar',
                'phone' => '082198765432',
                'email' => 'distankabbanjar@example.com',
                'address' => 'Martapura, Kalimantan Selatan',
            ]
        );

        // =========================================================================
        // 5. Contoh Transaksi Penerimaan Sampel (hanya diisi jika tabel masih kosong)
        // =========================================================================
        if (SampleRegistration::count() === 0) {
            $tanah = SampleType::where('code', 'T')->first();
            $air = SampleType::where('code', 'A')->first();
            $pupuk = SampleType::where('code', 'P')->first();

            $ph = TestType::where('code', 'PH')->first();
            $ntot = TestType::where('code', 'NTOT')->first();
            $dhl = TestType::where('code', 'DHL')->first();

            $year = now()->format('Y');
            $month = now()->format('m');

            // Contoh Order #1: Campuran (Tanah + Air), sehingga prefix No. Order memakai L.
            $reg1 = SampleRegistration::create([
                'registration_number' => "L.01/Lab/BRMP-RAWA/{$month}/{$year}",
                'customer_id' => $customer1->id,
                'received_by' => $petugas->id,
                'received_at' => now()->subDays(2),
                'notes' => 'Sampel lahan rawa pasang surut blok A.',
            ]);

            $s1 = Sample::create([
                'registration_id' => $reg1->id,
                'sample_type_id' => $tanah->id,
                'sample_code' => "001/{$year}",
                'sample_name' => 'Tanah Gambut Kedalaman 0-20 cm',
                'quantity' => 2,
                'unit' => 'kantong',
                'status' => 'selesai',
                'verified_by' => $analis->id,
            ]);
            $s1->testTypes()->attach([$ph->id, $ntot->id]);
            SampleActivityLog::create(['sample_id' => $s1->id, 'user_id' => $petugas->id, 'action' => 'diterima_loket', 'action_at' => now()->subDays(2)]);
            SampleActivityLog::create(['sample_id' => $s1->id, 'user_id' => $analis->id, 'action' => 'diverifikasi', 'action_at' => now()->subDays(2)->addHours(1)]);
            SampleActivityLog::create(['sample_id' => $s1->id, 'user_id' => $analis->id, 'action' => 'mulai_uji', 'action_at' => now()->subDay()]);
            SampleActivityLog::create(['sample_id' => $s1->id, 'user_id' => $analis->id, 'action' => 'selesai', 'action_at' => now()->subHours(4)]);

            $s2 = Sample::create([
                'registration_id' => $reg1->id,
                'sample_type_id' => $air->id,
                'sample_code' => "002/{$year}",
                'sample_name' => 'Air Saluran Tersier Blok A',
                'quantity' => 1,
                'unit' => 'botol',
                'status' => 'dalam_pengujian',
                'verified_by' => $analis->id,
            ]);
            $s2->testTypes()->attach([$ph->id, $dhl->id]);
            SampleActivityLog::create(['sample_id' => $s2->id, 'user_id' => $petugas->id, 'action' => 'diterima_loket', 'action_at' => now()->subDays(2)]);
            SampleActivityLog::create(['sample_id' => $s2->id, 'user_id' => $analis->id, 'action' => 'diverifikasi', 'action_at' => now()->subDays(2)->addHours(1)]);
            SampleActivityLog::create(['sample_id' => $s2->id, 'user_id' => $analis->id, 'action' => 'mulai_uji', 'action_at' => now()->subDay()]);

            // Contoh Order #2: Semua sampel Pupuk, sehingga prefix No. Order memakai P.
            $reg2 = SampleRegistration::create([
                'registration_number' => "P.02/Lab/BRMP-RAWA/{$month}/{$year}",
                'customer_id' => $customer2->id,
                'received_by' => $admin->id,
                'received_at' => now()->subDay(),
                'notes' => 'Pengujian rutin pupuk organik.',
            ]);

            $s3 = Sample::create([
                'registration_id' => $reg2->id,
                'sample_type_id' => $pupuk->id,
                'sample_code' => "003/{$year}",
                'sample_name' => 'Pupuk Kompos Jerami',
                'quantity' => 1,
                'unit' => 'kg',
                'status' => 'menunggu_verifikasi',
            ]);
            $s3->testTypes()->attach([$ntot->id]);
            SampleActivityLog::create(['sample_id' => $s3->id, 'user_id' => $admin->id, 'action' => 'diterima_loket', 'action_at' => now()->subDay()]);
        }
    }
}
