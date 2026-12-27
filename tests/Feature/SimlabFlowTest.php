<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Sample;
use App\Models\SampleRegistration;
use App\Models\SampleType;
use App\Models\TestType;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimlabFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_role_access_control_enforced(): void
    {
        $petugas = User::where('email', 'petugas@brmp.test')->first();
        $analis = User::where('email', 'analis@brmp.test')->first();

        $this->actingAs($petugas)
            ->get('/users')
            ->assertStatus(403);

        $this->actingAs($analis)
            ->get('/registrations/create')
            ->assertStatus(403);
    }

    public function test_full_registration_verification_testing_and_receipt_pdf_flow(): void
    {
        $petugas = User::where('email', 'petugas@brmp.test')->first();
        $analis = User::where('email', 'analis@brmp.test')->first();
        $customer = Customer::first();
        $tanah = SampleType::where('code', 'T')->first();
        $air = SampleType::where('code', 'A')->first();
        $testIds = TestType::take(2)->pluck('id')->all();
        $year = now()->format('Y');
        $month = now()->format('m');

        // 1. Petugas registers single-type sample (Tanah -> prefix T)
        $response = $this->actingAs($petugas)->post('/registrations', [
            'customer_mode' => 'existing',
            'customer_id' => $customer->id,
            'received_at' => now()->format('Y-m-d\TH:i'),
            'notes' => 'Test penerimaan',
            'samples' => [
                [
                    'sample_type_id' => $tanah->id,
                    'sample_name' => 'Tanah Uji Lab',
                    'quantity' => 2,
                    'unit' => 'kantong',
                    'test_types' => $testIds,
                ],
            ],
        ]);

        $registration = SampleRegistration::latest('id')->first();
        $response->assertRedirect(route('registrations.show', $registration));
        $this->assertEquals("T.03/Lab/BRMP-RAWA/{$month}/{$year}", $registration->registration_number);

        $sample = $registration->samples()->first();
        $this->assertEquals("004/{$year}", $sample->sample_code);
        $this->assertEquals('menunggu_verifikasi', $sample->status);
        $this->assertDatabaseHas('sample_activity_logs', [
            'sample_id' => $sample->id,
            'user_id' => $petugas->id,
            'action' => 'diterima_loket',
        ]);

        // 1b. Register mixed-type order (Tanah + Air -> prefix L)
        $this->actingAs($petugas)->post('/registrations', [
            'customer_mode' => 'existing',
            'customer_id' => $customer->id,
            'received_at' => now()->format('Y-m-d\TH:i'),
            'samples' => [
                [
                    'sample_type_id' => $tanah->id,
                    'sample_name' => 'Tanah Campur',
                    'quantity' => 1,
                    'unit' => 'kantong',
                    'test_types' => $testIds,
                ],
                [
                    'sample_type_id' => $air->id,
                    'sample_name' => 'Air Campur',
                    'quantity' => 1,
                    'unit' => 'botol',
                    'test_types' => $testIds,
                ],
            ],
        ]);

        $mixedReg = SampleRegistration::latest('id')->first();
        $this->assertEquals("L.04/Lab/BRMP-RAWA/{$month}/{$year}", $mixedReg->registration_number);
        $this->assertEquals(["005/{$year}", "006/{$year}"], $mixedReg->samples()->orderBy('id')->pluck('sample_code')->all());

        // 2. Receipt PDF (#10)
        $this->actingAs($petugas)
            ->get(route('registrations.receipt', $registration))
            ->assertStatus(200)
            ->assertHeader('content-type', 'application/pdf');

        // 3. Analis verifies -> diterima -> dalam_pengujian -> selesai
        $this->actingAs($analis)
            ->patch(route('samples.update-status', $sample), ['status' => 'diterima'])
            ->assertSessionHas('success');

        $this->actingAs($analis)
            ->patch(route('samples.update-status', $sample), ['status' => 'dalam_pengujian'])
            ->assertSessionHas('success');

        $this->actingAs($analis)
            ->patch(route('samples.update-status', $sample), ['status' => 'selesai'])
            ->assertSessionHas('success');

        $this->assertEquals('selesai', $sample->fresh()->status);

        // 4. Invalid transition rejected
        $this->actingAs($analis)
            ->patch(route('samples.update-status', $sample), ['status' => 'ditolak'])
            ->assertSessionHas('error');
    }

    public function test_all_seven_reports_and_exports_work(): void
    {
        $admin = User::where('email', 'admin@brmp.test')->first();

        $this->actingAs($admin)
            ->get(route('reports.index'))
            ->assertStatus(200);

        $reportRoutes = [
            'reports.penerimaan',
            'reports.rekapitulasi',
            'reports.status',
            'reports.jenis-sampel',
            'reports.jenis-pengujian',
            'reports.aktivitas-petugas',
            'reports.pelanggan',
        ];

        foreach ($reportRoutes as $routeName) {
            $this->actingAs($admin)
                ->get(route($routeName))
                ->assertStatus(200);

            $this->actingAs($admin)
                ->get(route($routeName, ['export' => 'pdf']))
                ->assertStatus(200)
                ->assertHeader('content-type', 'application/pdf');

            $this->actingAs($admin)
                ->get(route($routeName, ['export' => 'csv']))
                ->assertStatus(200);
        }
    }

    public function test_sample_filter_and_search_do_not_leak_other_statuses(): void
    {
        $admin = User::where('email', 'admin@brmp.test')->first();

        // Data seeder memiliki SMP-202612-0001 (selesai) dan SMP-202612-0003 (menunggu_verifikasi).
        // Mencari kata "Pupuk" sambil memfilter status "selesai" harus TIDAK menampilkan sampel menunggu_verifikasi.
        $response = $this->actingAs($admin)->get(route('samples.index', [
            'status' => 'selesai',
            'search' => 'Pupuk',
        ]));

        $response->assertStatus(200);
        $response->assertSee('Tidak ada sampel pada filter ini.');
        $this->assertCount(0, $response->viewData('samples'));
    }

    public function test_report_handles_invalid_date_query_safely(): void
    {
        $admin = User::where('email', 'admin@brmp.test')->first();

        $this->actingAs($admin)
            ->get(route('reports.rekapitulasi', [
                'start_date' => 'bukan-tanggal',
                'end_date' => 'invalid-999',
            ]))
            ->assertStatus(200);
    }

    public function test_registration_validation_keeps_sample_input_and_uses_indonesian_message(): void
    {
        $petugas = User::where('email', 'petugas@brmp.test')->first();
        $tanah = SampleType::where('code', 'T')->first();
        $testIds = TestType::take(2)->pluck('id')->all();

        $response = $this->actingAs($petugas)
            ->from(route('registrations.create'))
            ->post('/registrations', [
                'customer_mode' => 'existing',
                'customer_id' => '',
                'received_at' => now()->format('Y-m-d\TH:i'),
                'samples' => [
                    [
                        'sample_type_id' => $tanah->id,
                        'sample_name' => 'Tanah Tidak Boleh Hilang',
                        'quantity' => 3,
                        'unit' => 'kantong',
                        'test_types' => $testIds,
                    ],
                ],
            ]);

        $response->assertRedirect(route('registrations.create'));
        $response->assertSessionHasErrors([
            'customer_id' => 'Silakan pilih pelanggan terdaftar terlebih dahulu.',
        ]);

        // Pastikan halaman create kembali menampilkan isi sampel yang sudah diketik user.
        $this->actingAs($petugas)
            ->get(route('registrations.create'))
            ->assertStatus(200)
            ->assertSee('Tanah Tidak Boleh Hilang')
            ->assertSee('Silakan pilih pelanggan terdaftar terlebih dahulu.');
    }
}
