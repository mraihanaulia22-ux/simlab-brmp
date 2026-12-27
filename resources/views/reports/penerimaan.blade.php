@extends('layouts.app')
@section('title', 'Laporan Penerimaan Sampel (#1)')
@section('header', 'Laporan #1: Penerimaan Sampel')

@section('content')
@include('reports._filter')

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-600 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">No. Registrasi</th>
                <th class="px-4 py-3">Tgl Penerimaan</th>
                <th class="px-4 py-3">Nama Pelanggan</th>
                <th class="px-4 py-3">Jenis Sampel</th>
                <th class="px-4 py-3">Nama Sampel</th>
                <th class="px-4 py-3">Jumlah</th>
                <th class="px-4 py-3">Petugas Penerima</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($rows as $s)
                <tr>
                    <td class="px-4 py-2.5 font-medium text-emerald-800">{{ $s->registration->registration_number }}</td>
                    <td class="px-4 py-2.5">{{ $s->registration->received_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-2.5">{{ $s->registration->customer->name }}</td>
                    <td class="px-4 py-2.5">{{ $s->sampleType->name }}</td>
                    <td class="px-4 py-2.5">{{ $s->sample_name }}</td>
                    <td class="px-4 py-2.5">{{ $s->quantity }} {{ $s->unit }}</td>
                    <td class="px-4 py-2.5">{{ $s->registration->receiver->name }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="px-4 py-6 text-center text-slate-400">Tidak ada data pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
