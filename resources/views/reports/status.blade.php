@extends('layouts.app')
@section('title', 'Laporan Status Sampel (#3)')
@section('header', 'Laporan #3: Status Sampel')

@section('content')
@component('reports._filter', ['start' => $start, 'end' => $end])
    <div>
        <label class="block text-xs font-medium text-slate-600 mb-1">Status</label>
        <select name="status" class="rounded-lg border border-slate-300 px-3 py-1.5 text-sm">
            <option value="">Semua Status</option>
            @foreach(\App\Models\Sample::STATUSES as $k => $v)
                <option value="{{ $k }}" {{ $statusFilter === $k ? 'selected' : '' }}>{{ $v }}</option>
            @endforeach
        </select>
    </div>
@endcomponent

<div class="grid grid-cols-2 md:grid-cols-5 gap-3">
    @foreach($summary as $item)
        <div class="bg-white rounded-xl border border-slate-200 p-3">
            <div class="text-xs text-slate-500">{{ $item['label'] }}</div>
            <div class="text-xl font-bold text-slate-800">{{ $item['count'] }}</div>
        </div>
    @endforeach
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-600 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">No. Registrasi</th>
                <th class="px-4 py-3">Kode Sampel</th>
                <th class="px-4 py-3">Jenis & Nama Sampel</th>
                <th class="px-4 py-3">Pelanggan</th>
                <th class="px-4 py-3">Status</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($rows as $s)
                <tr>
                    <td class="px-4 py-2.5 font-medium">{{ $s->registration->registration_number }}</td>
                    <td class="px-4 py-2.5 font-mono text-xs">{{ $s->sample_code }}</td>
                    <td class="px-4 py-2.5">[{{ $s->sampleType->name }}] {{ $s->sample_name }}</td>
                    <td class="px-4 py-2.5">{{ $s->registration->customer->name }}</td>
                    <td class="px-4 py-2.5">
                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-xs border {{ $s->statusBadgeClass() }}">{{ $s->statusLabel() }}</span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Tidak ada data pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
