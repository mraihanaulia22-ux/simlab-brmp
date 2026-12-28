{{-- Halaman Pusat Laporan (Hub Page): menampilkan 7 kartu laporan aktif (#1 - #7) + highlight #8 Bukti Penerimaan Sampel --}}
@extends('layouts.app')

@section('title', 'Pusat Laporan - SIMLAB BRMP Lahan Rawa')
@section('header', 'Pusat Laporan')
@section('subheader', 'Pilih salah satu dari 7 laporan rekap laboratorium (#1 - #7) atau cetak Bukti Penerimaan Sampel (#8). Semua laporan mendukung filter tanggal, Export PDF, dan Export Excel (CSV).')

@section('content')
@php
    $reports = [
        [
            'no' => '#1',
            'title' => 'Laporan Penerimaan Sampel',
            'desc' => 'Daftar lengkap nomor registrasi, tanggal terima, pelanggan, jenis sampel, jumlah, dan petugas penerima.',
            'route' => 'reports.penerimaan',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>',
        ],
        [
            'no' => '#2',
            'title' => 'Laporan Rekapitulasi Sampel',
            'desc' => 'Total item sampel dan total wadah/unit per jenis sampel berdasarkan periode yang dipilih.',
            'route' => 'reports.rekapitulasi',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M3 14h18m-9-4v8m-7 0h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>',
        ],
        [
            'no' => '#3',
            'title' => 'Laporan Status Sampel',
            'desc' => 'Pantau jumlah dan daftar sampel menurut status: menunggu verifikasi, diterima, pengujian, selesai, atau ditolak.',
            'route' => 'reports.status',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>',
        ],
        [
            'no' => '#4',
            'title' => 'Laporan Berdasarkan Jenis Sampel',
            'desc' => 'Rekap perbandingan jumlah sampel tanah, air, tanaman, pupuk, dan jenis lainnya.',
            'route' => 'reports.jenis-sampel',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a2 2 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/>',
        ],
        [
            'no' => '#5',
            'title' => 'Laporan Berdasarkan Jenis Pengujian',
            'desc' => 'Rekap permintaan sampel untuk tiap parameter uji seperti pH, kadar air, N-Total, P2O5, dan lainnya.',
            'route' => 'reports.jenis-pengujian',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/>',
        ],
        [
            'no' => '#6',
            'title' => 'Laporan Aktivitas Petugas',
            'desc' => 'Jumlah sampel yang diterima, diverifikasi, dan ditolak oleh masing-masing petugas laboratorium.',
            'route' => 'reports.aktivitas-petugas',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/>',
        ],
        [
            'no' => '#7',
            'title' => 'Laporan Berdasarkan Pelanggan',
            'desc' => 'Riwayat penerimaan dan total sampel yang diserahkan oleh setiap pelanggan atau instansi.',
            'route' => 'reports.pelanggan',
            'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>',
        ],
    ];
@endphp

<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-4">
    @foreach($reports as $rep)
        <a href="{{ route($rep['route']) }}"
           class="group bg-white rounded-2xl border border-slate-200/80 p-5 hover:border-[#145a3a]/50 hover:shadow-sm transition flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between mb-3.5">
                    <span class="w-10 h-10 rounded-xl bg-emerald-50 text-[#145a3a] flex items-center justify-center group-hover:bg-[#145a3a] group-hover:text-white transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">{!! $rep['icon'] !!}</svg>
                    </span>
                    <span class="text-[11px] font-bold px-2.5 py-1 rounded-full bg-slate-100 text-slate-600">{{ $rep['no'] }}</span>
                </div>
                <h2 class="text-sm font-semibold text-slate-900 group-hover:text-[#145a3a] transition">{{ $rep['title'] }}</h2>
                <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">{{ $rep['desc'] }}</p>
            </div>
            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-semibold text-[#145a3a]">
                <span>Buka Laporan</span>
                <svg class="w-4 h-4 group-hover:translate-x-1 transition" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </div>
        </a>
    @endforeach
</div>

<div class="bg-emerald-50 rounded-2xl border-2 border-emerald-700/30 p-5 flex flex-wrap items-center justify-between gap-4 shadow-xs">
    <div class="flex items-center gap-3.5">
        <span class="w-11 h-11 rounded-xl bg-emerald-800 text-white flex items-center justify-center shrink-0">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
        </span>
        <div>
            <div class="flex items-center gap-2">
                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-800 text-white">#8</span>
                <h3 class="text-sm font-semibold text-emerald-950">Bukti Penerimaan Sampel (PDF)</h3>
            </div>
            <p class="text-xs text-emerald-900/80 mt-0.5">Dapat dicetak langsung dari halaman <strong>Registrasi Sampel</strong> atau tab Penerimaan Terbaru di Dashboard.</p>
        </div>
    </div>
    <a href="{{ route('registrations.index') }}" class="inline-flex items-center gap-1.5 bg-emerald-800 hover:bg-emerald-900 text-white px-4 py-2 rounded-full text-xs font-semibold transition">
        Buka Daftar Registrasi &rarr;
    </a>
</div>
@endsection
