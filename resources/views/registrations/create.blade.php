@extends('layouts.app')

@section('title', 'Penerimaan Sampel Baru - SIMLAB BRMP')
@section('header', 'Registrasi Penerimaan Sampel')
@section('subheader', 'Catat identitas pelanggan, detail sampel, dan parameter pengujian yang diminta.')

@push('styles')
<style>
    /* Pastikan ikon centang ikut berubah putih saat parameter uji dicentang */
    input.test-checkbox:checked + span svg {
        color: #ffffff;
    }
</style>
@endpush

@section('content')
@php
    // Pertahankan pilihan mode pelanggan & seluruh baris sampel saat validasi gagal
    $customerMode = old('customer_mode', 'existing');
    $oldSamples = old('samples');
    if (! is_array($oldSamples) || count($oldSamples) === 0) {
        $oldSamples = [[
            'sample_type_id' => $sampleTypes->first()?->id,
            'customer_sample_code' => '',
            'sample_name' => '',
            'quantity' => 1,
            'unit' => 'kantong',
            'weight_grams' => '',
            'packaging' => '',
            'condition' => '',
            'origin_village' => '',
            'origin_district' => '',
            'origin_regency' => '',
            'origin_province' => '',
            'origin_gps' => '',
            'price' => '',
            'test_types' => [],
        ]];
    }
    $groupedTests = $testTypes->groupBy(fn ($t) => $t->category ?: 'umum');
    $categoryOrder = ['tanah', 'air', 'pupuk', 'tanaman', 'umum'];
    $categoryLabels = \App\Models\TestType::CATEGORIES + ['umum' => 'Umum / Lainnya'];
    $typeCategoryMap = [
        'T' => 'tanah',
        'A' => 'air',
        'P' => 'pupuk',
        'Pc' => 'pupuk',
        'Tn' => 'tanaman',
    ];
@endphp

<form action="{{ route('registrations.store') }}" method="POST" class="space-y-5">
    @csrf

    <!-- Ringkasan Jumlah Sampel & Parameter Uji Secara Langsung -->
    <div class="bg-white rounded-2xl border border-slate-200/80 px-5 py-3 flex flex-wrap items-center justify-between gap-3 text-xs">
        <div class="flex flex-wrap items-center gap-4">
            <span class="text-slate-500">Total Baris Sampel: <strong id="sampleCountBadge" class="text-[#145a3a] font-bold">{{ count($oldSamples) }}</strong></span>
            <span class="text-slate-500">Parameter Uji Dipilih: <strong id="testCountBadge" class="text-[#145a3a] font-bold">0</strong></span>
            <span class="text-slate-500">Estimasi Total Biaya: <strong id="totalPriceBadge" class="text-[#145a3a] font-bold">Rp 0</strong></span>
        </div>
        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-[#145a3a] font-medium">Status awal otomatis: Menunggu Verifikasi</span>
    </div>

    <!-- Data Pelanggan & Waktu -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 space-y-4">
        <h2 class="text-sm font-semibold text-slate-900 border-b border-slate-100 pb-3">1. Identitas Pelanggan & Penerimaan</h2>

        <div class="inline-flex p-1 rounded-full bg-slate-100 border border-slate-200 text-xs font-semibold">
            <label class="cursor-pointer">
                <input type="radio" name="customer_mode" value="existing" {{ $customerMode === 'existing' ? 'checked' : '' }} onchange="toggleCustomerMode(this.value)" class="peer sr-only">
                <span class="block px-4 py-1.5 rounded-full peer-checked:bg-emerald-800 peer-checked:text-white peer-checked:shadow-sm text-slate-600 hover:text-slate-900 transition">Pelanggan Terdaftar</span>
            </label>
            <label class="cursor-pointer">
                <input type="radio" name="customer_mode" value="new" {{ $customerMode === 'new' ? 'checked' : '' }} onchange="toggleCustomerMode(this.value)" class="peer sr-only">
                <span class="block px-4 py-1.5 rounded-full peer-checked:bg-emerald-800 peer-checked:text-white peer-checked:shadow-sm text-slate-600 hover:text-slate-900 transition">Pelanggan Baru</span>
            </label>
        </div>

        <div id="existingCustomerBox" class="{{ $customerMode === 'existing' ? '' : 'hidden' }}">
            <label class="block text-xs font-medium text-slate-700 mb-1.5">Pelanggan / Instansi *</label>
            <select name="customer_id" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-sm">
                <option value="">-- Pilih Pelanggan --</option>
                @foreach($customers as $c)
                    <option value="{{ $c->id }}" {{ (string) old('customer_id') === (string) $c->id ? 'selected' : '' }}>
                        {{ $c->name }} {{ $c->institution ? '(' . $c->institution . ')' : '' }}
                    </option>
                @endforeach
            </select>
        </div>

        <div id="newCustomerBox" class="{{ $customerMode === 'new' ? '' : 'hidden' }} grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200/80">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Pelanggan *</label>
                <input type="text" name="new_customer_name" value="{{ old('new_customer_name') }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Instansi</label>
                <input type="text" name="new_customer_institution" value="{{ old('new_customer_institution') }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">No. HP</label>
                <input type="text" name="new_customer_phone" value="{{ old('new_customer_phone') }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Alamat</label>
                <input type="text" name="new_customer_address" value="{{ old('new_customer_address') }}" class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1.5">Tanggal & Jam Penerimaan *</label>
                <input type="datetime-local" name="received_at" value="{{ old('received_at', now()->format('Y-m-d\TH:i')) }}" required class="w-full rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#145a3a] px-3.5 py-2.5 text-sm focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1.5">Judul Penelitian / Proyek / Kegiatan</label>
                <input type="text" name="project_title" value="{{ old('project_title') }}" placeholder="Opsional (sesuai FM 8.2.1-DPA)" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#145a3a] px-3.5 py-2.5 text-sm focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1.5">Catatan (Opsional)</label>
                <input type="text" name="notes" value="{{ old('notes') }}" placeholder="Misal: Kondisi kemasan baik" class="w-full rounded-xl border border-slate-200 bg-slate-50/70 focus:bg-white focus:border-[#145a3a] px-3.5 py-2.5 text-sm focus:outline-none">
            </div>
        </div>
    </div>

    <!-- Daftar Sampel -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h2 class="text-sm font-semibold text-slate-900">2. Detail Sampel & Parameter Pengujian</h2>
            <button type="button" onclick="addSampleRow()" class="bg-emerald-800 text-white border border-emerald-200/80 hover:bg-emerald-600 px-3.5 py-1.5 rounded-full text-xs font-semibold transition">
                + Tambah Sampel
            </button>
        </div>

        <div id="samplesContainer" class="space-y-4">
            @foreach(array_values($oldSamples) as $idx => $sampleItem)
                @php
                    $selectedTests = array_map('strval', $sampleItem['test_types'] ?? []);
                @endphp
                <div class="sample-row p-4 rounded-2xl border border-slate-200/80 bg-slate-50/60 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-slate-700 row-title">Sampel #{{ $idx + 1 }}</span>
                        <button type="button" onclick="removeSampleRow(this)" class="text-xs font-medium text-rose-600 hover:underline">Hapus</button>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
                        <div class="sample-type-field md:col-span-2">
                            <label class="block text-xs font-medium text-slate-600 mb-1">Jenis Sampel *</label>
                            <select name="samples[{{ $idx }}][sample_type_id]" required onchange="filterTestParameters(this)" class="sample-type-select w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                                @foreach($sampleTypes as $type)
                                    <option value="{{ $type->id }}" data-category="{{ $typeCategoryMap[$type->code] ?? 'all' }}" {{ (string) ($sampleItem['sample_type_id'] ?? '') === (string) $type->id ? 'selected' : '' }}>
                                        {{ $type->name }} ({{ $type->code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-slate-600 mb-1">Kode Pelanggan</label>
                            <input type="text" name="samples[{{ $idx }}][customer_sample_code]" value="{{ $sampleItem['customer_sample_code'] ?? '' }}" placeholder="Misal: PLG-01" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                        </div>
                        <div class="md:col-span-3">
                            <label class="block text-xs font-medium text-slate-600 mb-1">Nama / Identitas Sampel *</label>
                            <input type="text" name="samples[{{ $idx }}][sample_name]" value="{{ $sampleItem['sample_name'] ?? '' }}" required placeholder="Contoh: Tanah Gambut Blok A" class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                        </div>
                        <div class="md:col-span-1">
                            <label class="block text-xs font-medium text-slate-600 mb-1">Jumlah *</label>
                            <input type="number" name="samples[{{ $idx }}][quantity]" value="{{ $sampleItem['quantity'] ?? 1 }}" min="1" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-slate-600 mb-1">Satuan *</label>
                            <input type="text" name="samples[{{ $idx }}][unit]" value="{{ $sampleItem['unit'] ?? 'kantong' }}" required class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-xs font-medium text-slate-600 mb-1">Biaya (Rp)</label>
                            <input type="text" inputmode="numeric" name="samples[{{ $idx }}][price]" value="{{ isset($sampleItem['price']) && $sampleItem['price'] !== '' ? number_format((int) preg_replace('/\D/', '', (string) $sampleItem['price']), 0, ',', '.') : '' }}" placeholder="100.000" oninput="formatRupiahInput(this); updateCounters()" class="sample-price-input w-full rounded-xl border border-slate-200 bg-white px-3 py-2 text-sm">
                        </div>
                    </div>

                    <!-- Detail Fisik & Asal Contoh (FM 8.2.1 - DPA) -->
                    <div class="rounded-xl bg-white border border-slate-200/70 p-3.5 space-y-3">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Berat (g)</label>
                                <input type="number" step="0.01" min="0" name="samples[{{ $idx }}][weight_grams]" value="{{ $sampleItem['weight_grams'] ?? '' }}" placeholder="Misal: 500" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white px-3 py-2 text-sm focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Kemasan</label>
                                <select name="samples[{{ $idx }}][packaging]" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white px-3 py-2 text-sm focus:outline-none">
                                    <option value="">- Pilih Kemasan -</option>
                                    @foreach(\App\Models\Sample::PACKAGINGS as $pkg)
                                        <option value="{{ $pkg }}" {{ ($sampleItem['packaging'] ?? '') === $pkg ? 'selected' : '' }}>{{ $pkg }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Kondisi</label>
                                <select name="samples[{{ $idx }}][condition]" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white px-3 py-2 text-sm focus:outline-none">
                                    <option value="">- Pilih Kondisi -</option>
                                    @foreach(\App\Models\Sample::CONDITIONS as $cond)
                                        <option value="{{ $cond }}" {{ ($sampleItem['condition'] ?? '') === $cond ? 'selected' : '' }}>{{ $cond }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-5 gap-3 pt-2 border-t border-slate-100">
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Desa</label>
                                <input type="text" name="samples[{{ $idx }}][origin_village]" value="{{ $sampleItem['origin_village'] ?? '' }}" placeholder="Nama desa" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white px-3 py-2 text-sm focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Kecamatan</label>
                                <input type="text" name="samples[{{ $idx }}][origin_district]" value="{{ $sampleItem['origin_district'] ?? '' }}" placeholder="Nama kecamatan" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white px-3 py-2 text-sm focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Kab. / Kota</label>
                                <input type="text" name="samples[{{ $idx }}][origin_regency]" value="{{ $sampleItem['origin_regency'] ?? '' }}" placeholder="Nama kab./kota" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white px-3 py-2 text-sm focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Provinsi</label>
                                <input type="text" name="samples[{{ $idx }}][origin_province]" value="{{ $sampleItem['origin_province'] ?? '' }}" placeholder="Kalimantan Selatan" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white px-3 py-2 text-sm focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-slate-600 mb-1">Koordinat GPS</label>
                                <input type="text" name="samples[{{ $idx }}][origin_gps]" value="{{ $sampleItem['origin_gps'] ?? '' }}" placeholder="-3.44, 114.83" class="w-full rounded-xl border border-slate-200 bg-slate-50/60 focus:bg-white px-3 py-2 text-sm focus:outline-none">
                            </div>
                        </div>
                    </div>

                    <!-- Parameter Pengujian (berbasis Tab per Kategori) -->
                    <div class="pt-2 space-y-3">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <label class="block text-xs font-semibold text-slate-700">Parameter / Jenis Pengujian *</label>
                            <div class="inline-flex flex-wrap p-1 rounded-full bg-slate-100 border border-slate-200 gap-1 test-tabs">
                                @foreach($categoryOrder as $catKey)
                                    @if(isset($groupedTests[$catKey]) && $groupedTests[$catKey]->count() > 0)
                                        <button type="button"
                                                data-tab-category="{{ $catKey }}"
                                                onclick="selectTestTab(this)"
                                                class="test-tab-btn px-3 py-1 rounded-full text-xs font-semibold transition text-slate-600 hover:text-slate-900">
                                            {{ $categoryLabels[$catKey] ?? $catKey }}
                                        </button>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                        <div class="test-groups-container">
                            @foreach($categoryOrder as $catKey)
                                @if(isset($groupedTests[$catKey]) && $groupedTests[$catKey]->count() > 0)
                                    <div class="test-group hidden" data-category="{{ $catKey }}">
                                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2">
                                            @foreach($groupedTests[$catKey] as $test)
                                                <label class="cursor-pointer">
                                                    <input type="checkbox" name="samples[{{ $idx }}][test_types][]" value="{{ $test->id }}"
                                                           {{ in_array((string) $test->id, $selectedTests, true) ? 'checked' : '' }}
                                                           onchange="updateCounters()" class="peer sr-only test-checkbox">
                                                    <span class="flex items-center gap-2 text-xs bg-white px-3 py-2 rounded-xl border border-slate-200 text-slate-700 hover:border-emerald-700/60 peer-checked:border-emerald-800 peer-checked:bg-emerald-800 peer-checked:text-white peer-checked:font-semibold peer-checked:shadow-sm transition">
                                                        <svg class="w-3.5 h-3.5 text-slate-300 shrink-0 transition" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                        <span class="truncate" title="{{ $test->name }}">{{ $test->name }}</span>
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="flex items-center gap-3">
        <button type="submit" class="bg-[#145a3a] hover:bg-[#0f462d] text-white px-6 py-2.5 rounded-full text-sm font-semibold shadow-xs transition">Simpan Penerimaan Sampel</button>
        <a href="{{ route('registrations.index') }}" class="bg-white border border-slate-200 hover:bg-slate-50 text-slate-700 px-6 py-2.5 rounded-full text-sm font-medium transition">Batal</a>
    </div>
</form>

@push('scripts')
<script>
// Penghitung index unik untuk setiap baris sampel baru yang ditambahkan (samples[0], samples[1], dst).
let rowIndex = {{ count($oldSamples) }};

// Menampilkan pilihan pelanggan terdaftar ATAU form input pelanggan baru.
function toggleCustomerMode(mode) {
    document.getElementById('existingCustomerBox').classList.toggle('hidden', mode !== 'existing');
    document.getElementById('newCustomerBox').classList.toggle('hidden', mode !== 'new');
}

// Format angka ke format Rupiah bertitik (contoh: 100000 -> 100.000).
function formatRupiahInput(el) {
    const digits = (el.value || '').replace(/\D/g, '');
    el.value = digits ? parseInt(digits, 10).toLocaleString('id-ID') : '';
}

// Memperbarui angka ringkasan (jumlah baris sampel, parameter uji, & estimasi total biaya).
function updateCounters() {
    const rows = document.querySelectorAll('.sample-row');
    document.getElementById('sampleCountBadge').textContent = rows.length;
    rows.forEach((row, i) => {
        row.querySelector('.row-title').textContent = 'Sampel #' + (i + 1);
    });
    const checkedTests = document.querySelectorAll('.test-checkbox:checked').length;
    document.getElementById('testCountBadge').textContent = checkedTests;

    let totalPrice = 0;
    document.querySelectorAll('.sample-price-input').forEach(input => {
        const digits = (input.value || '').replace(/\D/g, '');
        const val = parseInt(digits, 10);
        if (!isNaN(val) && val > 0) {
            totalPrice += val;
        }
    });
    document.getElementById('totalPriceBadge').textContent = 'Rp ' + totalPrice.toLocaleString('id-ID');
}

// Aktifkan tab kategori parameter tertentu pada 1 baris sampel.
function activateTestTab(row, category) {
    const tabs = row.querySelectorAll('.test-tab-btn');
    if (tabs.length === 0) return;

    let targetTab = Array.from(tabs).find(t => t.dataset.tabCategory === category);
    if (!targetTab) {
        targetTab = tabs[0];
        category = targetTab.dataset.tabCategory;
    }

    tabs.forEach(btn => {
        const isActive = btn.dataset.tabCategory === category;
        btn.classList.toggle('bg-emerald-800', isActive);
        btn.classList.toggle('text-white', isActive);
        btn.classList.toggle('shadow-sm', isActive);
        btn.classList.toggle('text-slate-600', !isActive);
        btn.classList.toggle('hover:text-slate-900', !isActive);
    });

    row.querySelectorAll('.test-group').forEach(group => {
        group.classList.toggle('hidden', group.dataset.category !== category);
    });
}

function selectTestTab(btn) {
    const row = btn.closest('.sample-row');
    if (!row) return;
    activateTestTab(row, btn.dataset.tabCategory);
}

// Otomatis pindahkan tab parameter mengikuti jenis sampel yang dipilih.
function filterTestParameters(selectEl) {
    const row = selectEl.closest('.sample-row');
    if (!row) return;
    const selectedOption = selectEl.options[selectEl.selectedIndex];
    const targetCategory = selectedOption ? (selectedOption.dataset.category || 'tanah') : 'tanah';
    activateTestTab(row, targetCategory === 'all' ? 'tanah' : targetCategory);
}

// Menduplikasi baris sampel pertama agar petugas bisa menginput banyak sampel dalam 1 registrasi.
function addSampleRow() {
    const container = document.getElementById('samplesContainer');
    const firstRow = container.querySelector('.sample-row');
    const clone = firstRow.cloneNode(true);

    // Lepas pembungkus custom-select hasil duplikasi agar bisa diinisialisasi ulang dengan bersih.
    const typeField = clone.querySelector('.sample-type-field');
    const clonedSelect = typeField.querySelector('select');
    const clonedWrapper = typeField.querySelector('.custom-select-wrapper');
    if (clonedSelect && clonedWrapper) {
        delete clonedSelect.dataset.customReady;
        clonedSelect.classList.remove('hidden');
        clonedSelect.selectedIndex = 0;
        clonedWrapper.replaceWith(clonedSelect);
    }

    clone.querySelectorAll('input, select').forEach(el => {
        if (el.name) {
            el.name = el.name.replace(/samples\[\d+\]/, `samples[${rowIndex}]`);
        }
        if (el.type === 'checkbox') {
            el.checked = false;
        } else if (el.type === 'text' && !el.name.includes('[unit]')) {
            el.value = '';
        } else if (el.type === 'number' && el.name.includes('[weight_grams]')) {
            el.value = '';
        } else if (el.type === 'number') {
            el.value = 1;
        } else if (el.tagName === 'SELECT' && !el.classList.contains('sample-type-select')) {
            el.selectedIndex = 0;
        }
    });

    const toggleBtn = clone.querySelector('[data-show-all]');
    if (toggleBtn) {
        toggleBtn.dataset.showAll = '0';
        toggleBtn.textContent = 'Tampilkan semua kategori';
    }

    container.appendChild(clone);
    if (typeof initCustomSelects === 'function') {
        initCustomSelects(clone);
    }
    const newSelect = clone.querySelector('.sample-type-select');
    if (newSelect) filterTestParameters(newSelect);
    rowIndex++;
    updateCounters();
}

// Menghapus baris sampel tertentu (minimal harus tersisa 1 baris sampel).
function removeSampleRow(btn) {
    const container = document.getElementById('samplesContainer');
    if (container.querySelectorAll('.sample-row').length <= 1) {
        alert('Minimal harus ada 1 sampel.');
        return;
    }
    btn.closest('.sample-row').remove();
    updateCounters();
}

// Hitung ulang angka ringkasan & filter parameter saat halaman dimuat (misal setelah gagal validasi).
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.sample-type-select').forEach(filterTestParameters);
    updateCounters();
});
</script>
@endpush
@endsection
