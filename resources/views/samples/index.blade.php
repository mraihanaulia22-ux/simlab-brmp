{{-- Halaman daftar sampel dengan tab filter status 1-klik dan tombol aksi ubah status --}}
@extends('layouts.app')

@section('title', 'Verifikasi & Status Sampel - SIMLAB BRMP')
@section('header', 'Verifikasi & Status Sampel')
@section('subheader', 'Klik tab status untuk menyaring sampel dengan cepat dan perbarui status pengujian langsung dari tabel.')

@section('content')
<!-- Tab Filter Status Cepat 1-Klik -->
@php
    $tabs = [
        ['key' => '', 'label' => 'Semua', 'count' => $statusCounts['all'], 'icon' => '<rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>'],
        ['key' => 'menunggu_verifikasi', 'label' => 'Menunggu', 'count' => $statusCounts['menunggu_verifikasi'], 'icon' => '<circle cx="12" cy="12" r="9"/><path stroke-linecap="round" d="M12 7v5l3 2"/>'],
        ['key' => 'diterima', 'label' => 'Diterima', 'count' => $statusCounts['diterima'], 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>'],
        ['key' => 'dalam_pengujian', 'label' => 'Diuji', 'count' => $statusCounts['dalam_pengujian'], 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 3h6m-5 0v5.586a1 1 0 01-.293.707l-4.414 4.414A2 2 0 006.707 17H17.293a2 2 0 001.414-3.414l-4.414-4.414A1 1 0 0114 8.586V3"/>'],
        ['key' => 'selesai', 'label' => 'Selesai', 'count' => $statusCounts['selesai'], 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
        ['key' => 'ditolak', 'label' => 'Ditolak', 'count' => $statusCounts['ditolak'], 'icon' => '<path stroke-linecap="round" stroke-linejoin="round" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>'],
    ];
@endphp

<div class="flex flex-wrap items-center justify-between gap-3">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-1.5 inline-flex flex-wrap gap-1 text-xs font-semibold">
        @foreach($tabs as $t)
            @php $isActive = $status === $t['key']; @endphp
            <a href="{{ route('samples.index', array_filter(['status' => $t['key'], 'search' => $search])) }}"
               class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl transition {{ $isActive ? 'bg-[#145a3a] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50' }}">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">{!! $t['icon'] !!}</svg>
                <span>{{ $t['label'] }}</span>
                <span class="px-1.5 py-0.2 rounded-full text-[10px] {{ $isActive ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">{{ $t['count'] }}</span>
            </a>
        @endforeach
    </div>

    <form action="{{ route('samples.index') }}" method="GET" class="flex gap-2">
        @if($status)<input type="hidden" name="status" value="{{ $status }}">@endif
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari No. Lab / nama sampel..."
               class="rounded-full bg-white border border-slate-200 px-4 py-2 text-xs w-56 focus:outline-none focus:border-[#145a3a]">
        <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-full text-xs font-semibold transition">Cari</button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50/80 text-xs text-slate-500 border-b border-slate-200/80">
            <tr>
                <th class="px-4 py-3 font-semibold">No. Lab</th>
                <th class="px-4 py-3 font-semibold">No. Order</th>
                <th class="px-4 py-3 font-semibold">Pelanggan</th>
                <th class="px-4 py-3 font-semibold">Jenis & Nama Sampel</th>
                <th class="px-4 py-3 font-semibold">Status</th>
                @if(in_array(auth()->user()->role, ['admin', 'analis']))
                    <th class="px-4 py-3 font-semibold text-center whitespace-nowrap">Aksi Cepat</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($samples as $sample)
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="px-4 py-3 font-mono text-xs font-semibold text-slate-800">{{ $sample->sample_code }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('registrations.show', $sample->registration) }}" class="text-[#145a3a] hover:underline font-medium text-xs">
                            {{ $sample->registration->registration_number }}
                        </a>
                    </td>
                    <td class="px-4 py-3 text-slate-700">{{ $sample->registration->customer->name }}</td>
                    <td class="px-4 py-3">
                        <span class="text-xs text-slate-400">[{{ $sample->sampleType->name }}]</span>
                        <span class="font-medium text-slate-800">{{ $sample->sample_name }}</span>
                        <span class="text-xs text-slate-400">({{ $sample->quantity }} {{ $sample->unit }})</span>
                        @if($sample->customer_sample_code)
                            <div class="text-[11px] text-[#145a3a] font-medium mt-0.5">Kode Plg: {{ $sample->customer_sample_code }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $sample->statusBadgeClass() }}">
                            {{ $sample->statusLabel() }}
                        </span>
                    </td>
                    @if(in_array(auth()->user()->role, ['admin', 'analis']))
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            @include('samples._status_actions', ['sample' => $sample])
                        </td>
                    @endif
                </tr>
            @empty
                <tr><td colspan="6" class="px-4 py-10 text-center text-xs text-slate-400">Tidak ada sampel pada filter ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div>{{ $samples->links() }}</div>
@endsection
