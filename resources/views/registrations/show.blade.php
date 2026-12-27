{{-- Halaman detail 1 registrasi penerimaan sampel beserta daftar sampel & tombol cetak PDF #10 --}}
@extends('layouts.app')

@section('title', 'Detail Registrasi ' . $registration->registration_number)
@section('header', 'Detail Penerimaan Sampel: ' . $registration->registration_number)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('registrations.index') }}" class="text-sm text-slate-600 hover:text-slate-900">&larr; Kembali ke Daftar</a>
    <a href="{{ route('registrations.receipt', $registration) }}" target="_blank"
       class="bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-2 rounded-lg text-sm font-medium">
        Cetak Bukti Penerimaan Sampel (PDF #10)
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
    <div>
        <div class="text-xs text-slate-400">No. Order</div>
        <div class="font-bold text-emerald-800 text-base">{{ $registration->registration_number }}</div>
    </div>
    <div>
        <div class="text-xs text-slate-400">Tanggal & Jam Penerimaan</div>
        <div class="font-medium">{{ $registration->received_at->format('d F Y, H:i') }}</div>
    </div>
    <div>
        <div class="text-xs text-slate-400">Pelanggan / Instansi</div>
        <div class="font-medium">{{ $registration->customer->name }}</div>
        <div class="text-xs text-slate-500">{{ $registration->customer->institution ?? '-' }} &bull; {{ $registration->customer->phone ?? '-' }}</div>
    </div>
    <div>
        <div class="text-xs text-slate-400">Petugas Penerima</div>
        <div class="font-medium">{{ $registration->receiver->name }}</div>
        @if($registration->notes)
            <div class="text-xs text-slate-500 mt-1">Catatan: {{ $registration->notes }}</div>
        @endif
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 font-semibold text-sm text-slate-800">Daftar Sampel yang Diterima</div>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-600 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">No. Lab</th>
                <th class="px-4 py-3">Jenis</th>
                <th class="px-4 py-3">Identitas Sampel</th>
                <th class="px-4 py-3">Jumlah</th>
                <th class="px-4 py-3">Pengujian Diminta</th>
                <th class="px-4 py-3">Status</th>
                @if(in_array(auth()->user()->role, ['admin', 'analis']))
                    <th class="px-4 py-3 text-right">Ubah Status</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($registration->samples as $sample)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $sample->sample_code }}</td>
                    <td class="px-4 py-3">{{ $sample->sampleType->name }}</td>
                    <td class="px-4 py-3 font-medium">{{ $sample->sample_name }}</td>
                    <td class="px-4 py-3">{{ $sample->quantity }} {{ $sample->unit }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1">
                            @foreach($sample->testTypes as $test)
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs">{{ $test->name }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="px-2.5 py-0.5 rounded-full text-xs border {{ $sample->statusBadgeClass() }}">
                            {{ $sample->statusLabel() }}
                        </span>
                    </td>
                    @if(in_array(auth()->user()->role, ['admin', 'analis']))
                        <td class="px-4 py-3 text-right space-x-1">
                            @include('samples._status_actions', ['sample' => $sample])
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
