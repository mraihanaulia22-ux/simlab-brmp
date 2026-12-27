@extends('layouts.app')

@section('title', 'Dashboard - SIMLAB BRMP Lahan Rawa')

@section('content')
@php
    $defaultTab = auth()->user()->role === 'petugas_penerima' ? 'recent' : 'pending';
    $canVerify = in_array(auth()->user()->role, ['admin', 'analis']);
    $canReceive = in_array(auth()->user()->role, ['admin', 'petugas_penerima']);
@endphp

<!-- Baris Judul & Tombol Aksi Cepat -->
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900 tracking-tight">Halo, {{ auth()->user()->name }}</h1>
        <p class="text-xs text-slate-500 mt-1">Ringkasan penerimaan dan antrian kerja Laboratorium Pengujian BRMP Lahan Rawa.</p>
    </div>
    <div class="flex items-center gap-2.5">
        @if($canReceive)
            <a href="{{ route('registrations.create') }}"
               class="inline-flex items-center gap-1.5 bg-[#145a3a] hover:bg-[#0f462d] text-white text-xs font-semibold px-4 py-2.5 rounded-full shadow-xs transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Penerimaan Baru
            </a>
        @endif
        <a href="{{ route('reports.index') }}"
           class="inline-flex items-center gap-1.5 bg-white hover:bg-slate-50 text-slate-700 border border-slate-200 text-xs font-semibold px-4 py-2.5 rounded-full transition">
            <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m4 6V7m4 10v-3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            Pusat Laporan
        </a>
    </div>
</div>

<!-- 4 Kartu Ringkasan KPI (Bisa Diklik ke Filter Status) -->
<div class="grid grid-cols-2 xl:grid-cols-4 gap-4">
    <a href="{{ route('samples.index') }}" class="group lab-card-dark rounded-2xl p-5 text-white flex flex-col justify-between min-h-[130px] hover:shadow-md transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-emerald-100/90">Total Sampel</span>
            <svg class="w-5 h-5 text-emerald-200 group-hover:scale-110 transition" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
        </div>
        <div class="mt-3">
            <div class="font-heading text-3xl font-bold tracking-tight">{{ $stats['total_samples'] }}</div>
            <div class="text-[11px] text-emerald-100/75 mt-1">{{ $stats['total_registrations'] }} registrasi masuk</div>
        </div>
    </a>

    <a href="{{ route('samples.index', ['status' => 'menunggu_verifikasi']) }}" class="group bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between min-h-[130px] hover:border-[#145a3a]/40 transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-slate-600">Menunggu Verifikasi</span>
            <svg class="w-5 h-5 text-amber-600 group-hover:scale-110 transition" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
        </div>
        <div class="mt-3">
            <div class="font-heading text-3xl font-bold text-slate-900 tracking-tight">{{ $stats['menunggu_verifikasi'] }}</div>
            <div class="text-[11px] text-slate-500 mt-1">Klik untuk periksa</div>
        </div>
    </a>

    <a href="{{ route('samples.index', ['status' => 'dalam_pengujian']) }}" class="group bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between min-h-[130px] hover:border-[#145a3a]/40 transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-slate-600">Dalam Pengujian</span>
            <svg class="w-5 h-5 text-slate-600 group-hover:scale-110 transition" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6m-5 0v5.586a1 1 0 01-.293.707l-4.414 4.414A2 2 0 006.707 17H17.293a2 2 0 001.414-3.414l-4.414-4.414A1 1 0 0114 8.586V3"/></svg>
        </div>
        <div class="mt-3">
            <div class="font-heading text-3xl font-bold text-slate-900 tracking-tight">{{ $stats['dalam_pengujian'] }}</div>
            <div class="text-[11px] text-slate-500 mt-1">{{ $stats['diterima'] }} siap mulai uji</div>
        </div>
    </a>

    <a href="{{ route('samples.index', ['status' => 'selesai']) }}" class="group bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between min-h-[130px] hover:border-[#145a3a]/40 transition">
        <div class="flex items-center justify-between">
            <span class="text-xs font-medium text-slate-600">Sampel Selesai</span>
            <svg class="w-5 h-5 text-[#145a3a] group-hover:scale-110 transition" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
        <div class="mt-3">
            <div class="font-heading text-3xl font-bold text-slate-900 tracking-tight">{{ $stats['selesai'] }}</div>
            <div class="text-[11px] text-[#145a3a] font-medium mt-1">{{ $stats['completion_pct'] }}% terselesaikan</div>
        </div>
    </a>
</div>

<!-- Meja Kerja Harian 2 Kolom -->
<div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
    <!-- Kolom Kiri: Antrian Kerja 2 Tab (Verifikasi 1-Klik / Cetak PDF #10) -->
    <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-4 mb-4">
            <div class="inline-flex p-1 rounded-full bg-slate-100 text-xs font-semibold">
                <button type="button" onclick="switchWorkbenchTab('pending')" id="tabBtn-pending"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition {{ $defaultTab === 'pending' ? 'bg-white text-[#145a3a] shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                    Perlu Verifikasi
                    <span class="px-1.5 py-0.2 rounded-full bg-slate-200/80 text-slate-700 text-[10px]">{{ $stats['menunggu_verifikasi'] }}</span>
                </button>
                <button type="button" onclick="switchWorkbenchTab('recent')" id="tabBtn-recent"
                        class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition {{ $defaultTab === 'recent' ? 'bg-white text-[#145a3a] shadow-xs' : 'text-slate-500 hover:text-slate-800' }}">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Penerimaan Terbaru
                </button>
            </div>
            <a id="workbenchSeeAll" href="{{ $defaultTab === 'pending' ? route('samples.index', ['status' => 'menunggu_verifikasi']) : route('registrations.index') }}"
               class="text-xs font-medium text-[#145a3a] hover:underline">Lihat semua</a>
        </div>

        <!-- Tab 1: Sampel Menunggu Verifikasi -->
        <div id="tabPanel-pending" class="{{ $defaultTab === 'pending' ? '' : 'hidden' }} divide-y divide-slate-100">
            @forelse($pendingSamplesList as $sample)
                <div class="py-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-amber-50 text-amber-700 font-bold text-[10px] flex items-center justify-center shrink-0">
                            {{ $sample->sampleType->code }}
                        </span>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">{{ $sample->sample_name }}</div>
                            <div class="text-[11px] text-slate-400 truncate">{{ $sample->sample_code }} &bull; {{ $sample->registration->customer->name }} ({{ $sample->quantity }} {{ $sample->unit }})</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        @if($canVerify)
                            @include('samples._status_actions', ['sample' => $sample])
                        @else
                            <a href="{{ route('registrations.show', $sample->registration) }}" class="px-3 py-1 rounded-full border border-slate-200 text-xs text-slate-600 hover:border-[#145a3a]">Detail</a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="py-12 text-center">
                    <svg class="w-10 h-10 text-emerald-600/40 mx-auto mb-2" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <div class="text-sm font-medium text-slate-700">Semua sampel sudah diverifikasi</div>
                    <div class="text-xs text-slate-400 mt-0.5">Tidak ada antrian menunggu pemeriksaan saat ini.</div>
                </div>
            @endforelse
        </div>

        <!-- Tab 2: Penerimaan Terbaru (1-Klik Cetak PDF #10) -->
        <div id="tabPanel-recent" class="{{ $defaultTab === 'recent' ? '' : 'hidden' }} divide-y divide-slate-100">
            @forelse($recentRegistrations as $reg)
                <div class="py-3 flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-emerald-50 text-[#145a3a] font-bold text-[10px] flex items-center justify-center shrink-0">
                            {{ $reg->samples->first()?->sampleType?->code ?? 'LB' }}
                        </span>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-slate-800 truncate">{{ $reg->registration_number }} &mdash; {{ $reg->customer->name }}</div>
                            <div class="text-[11px] text-slate-400 truncate">{{ $reg->received_at->format('d M Y, H:i') }} &bull; {{ $reg->samples->count() }} item sampel</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-1.5 shrink-0">
                        <a href="{{ route('registrations.show', $reg) }}"
                           class="inline-flex items-center gap-1 px-3 py-1 rounded-full border border-slate-200 bg-white hover:border-[#145a3a] hover:text-[#145a3a] text-slate-700 text-xs font-medium transition">
                            Detail
                        </a>
                        <a href="{{ route('registrations.receipt', $reg) }}" target="_blank" title="Cetak Bukti Penerimaan Sampel (#10)"
                           class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#145a3a] hover:bg-[#0f462d] text-white text-xs font-medium transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
                            PDF
                        </a>
                    </div>
                </div>
            @empty
                <div class="py-12 text-center text-xs text-slate-400">Belum ada data penerimaan sampel.</div>
            @endforelse
        </div>
    </div>

    <!-- Kolom Kanan: Ringkasan Grafik 7 Hari & Jenis Sampel -->
    <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-5 flex flex-col justify-between space-y-5">
        <div>
            <div class="flex items-center justify-between mb-3">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Ringkasan 7 Hari Terakhir</h2>
                    <p class="text-[11px] text-slate-400">Tren sampel masuk per hari</p>
                </div>
                <span class="inline-flex items-center gap-1 text-[11px] font-semibold px-2.5 py-1 rounded-full bg-emerald-50 text-[#145a3a]">
                    {{ $stats['completion_pct'] }}% Selesai
                </span>
            </div>
            <div class="h-40">
                <canvas id="weeklyChart"></canvas>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-100">
            <div class="flex items-center justify-between text-xs mb-2">
                <span class="font-semibold text-slate-700">Komposisi Jenis Sampel</span>
                <a href="{{ route('reports.jenis-sampel') }}" class="text-[11px] text-[#145a3a] hover:underline">Laporan #5</a>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                @foreach($sampleByTypes as $type)
                    <div class="flex items-center justify-between px-3 py-2 rounded-xl bg-slate-50 border border-slate-100 text-xs">
                        <span class="text-slate-600 truncate">{{ $type->name }}</span>
                        <span class="font-bold text-slate-900 ml-2">{{ $type->samples_count }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
{{-- Library Chart.js untuk menggambar grafik batang 7 hari terakhir --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
// Alamat link "Lihat semua" yang berubah mengikuti tab aktif (Perlu Verifikasi / Penerimaan Terbaru).
const pendingUrl = "{{ route('samples.index', ['status' => 'menunggu_verifikasi']) }}";
const recentUrl = "{{ route('registrations.index') }}";

// Berpindah tab pada panel Meja Kerja tanpa reload halaman.
function switchWorkbenchTab(tab) {
    const isPending = tab === 'pending';
    document.getElementById('tabPanel-pending').classList.toggle('hidden', !isPending);
    document.getElementById('tabPanel-recent').classList.toggle('hidden', isPending);

    const activeCls = 'inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition bg-white text-[#145a3a] shadow-xs';
    const inactiveCls = 'inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full transition text-slate-500 hover:text-slate-800';

    document.getElementById('tabBtn-pending').className = isPending ? activeCls : inactiveCls;
    document.getElementById('tabBtn-recent').className = !isPending ? activeCls : inactiveCls;
    document.getElementById('workbenchSeeAll').href = isPending ? pendingUrl : recentUrl;
}

// Data 7 hari terakhir yang dikirim dari DashboardController.
const weeklyLabels = @json($weeklyLabels);
const weeklyCounts = @json($weeklyCounts);
const maxVal = Math.max(...weeklyCounts, 1);

// Membuat pola arsir diagonal tipis untuk hari yang tidak ada sampel masuk.
function createHatchPattern() {
    const c = document.createElement('canvas');
    c.width = 10; c.height = 10;
    const ctx = c.getContext('2d');
    ctx.strokeStyle = '#cbd5e1';
    ctx.lineWidth = 2;
    ctx.beginPath(); ctx.moveTo(0, 10); ctx.lineTo(10, 0); ctx.stroke();
    return ctx.createPattern(c, 'repeat');
}

const hatch = createHatchPattern();
const barColors = weeklyCounts.map(v => v === maxVal && v > 0 ? '#145a3a' : (v > 0 ? '#4fa07b' : hatch));

// Inisialisasi grafik batang penerimaan sampel 7 hari terakhir.
new Chart(document.getElementById('weeklyChart'), {
    type: 'bar',
    data: {
        labels: weeklyLabels,
        datasets: [{
            data: weeklyCounts.map(v => v === 0 ? 0.25 : v),
            backgroundColor: barColors,
            borderRadius: 999,
            borderSkipped: false,
            barPercentage: 0.58,
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: { display: false },
            tooltip: { callbacks: { label: (ctx) => weeklyCounts[ctx.dataIndex] + ' sampel masuk' } }
        },
        scales: {
            y: { display: false, beginAtZero: true, suggestedMax: maxVal + 1 },
            x: { grid: { display: false }, border: { display: false }, ticks: { color: '#64748b', font: { size: 11 } } }
        }
    }
});
</script>
@endpush
