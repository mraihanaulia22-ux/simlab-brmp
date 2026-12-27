@extends('layouts.app')
@section('title', 'Laporan Penerimaan Berdasarkan Pelanggan (#8)')
@section('header', 'Laporan #8: Penerimaan Berdasarkan Pelanggan')

@section('content')
@component('reports._filter', ['start' => $start, 'end' => $end])
    <div>
        <label class="block text-xs font-medium text-slate-600 mb-1">Pelanggan</label>
        <select name="customer_id" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <option value="">Semua Pelanggan</option>
            @foreach($customers as $c)
                <option value="{{ $c->id }}" {{ (string)$customerId === (string)$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
@endcomponent

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-600 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Nama Pelanggan</th>
                <th class="px-4 py-3">Instansi</th>
                <th class="px-4 py-3 text-right">Jml Registrasi</th>
                <th class="px-4 py-3 text-right">Jml Sampel Diserahkan</th>
                <th class="px-4 py-3">Riwayat Penerimaan</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($rows as $c)
                <tr>
                    <td class="px-4 py-2.5 font-medium">{{ $c->name }}</td>
                    <td class="px-4 py-2.5 text-slate-600">{{ $c->institution ?? '-' }}</td>
                    <td class="px-4 py-2.5 text-right">{{ $c->total_registrations }}</td>
                    <td class="px-4 py-2.5 text-right font-semibold">{{ $c->total_samples }}</td>
                    <td class="px-4 py-2.5 text-xs text-slate-600">
                        @forelse($c->registrations as $reg)
                            <a href="{{ route('registrations.show', $reg) }}" class="text-emerald-700 hover:underline mr-2">
                                {{ $reg->registration_number }} ({{ $reg->received_at->format('d/m/Y') }})
                            </a>
                        @empty
                            <span class="text-slate-400">Tidak ada di periode ini</span>
                        @endforelse
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Tidak ada data pelanggan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
