@extends('layouts.app')
@section('title', 'Laporan Rekapitulasi Sampel (#2)')
@section('header', 'Laporan #2: Rekapitulasi Sampel')

@section('content')
@include('reports._filter')

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-600 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Jenis Sampel</th>
                <th class="px-4 py-3 text-right">Total Sampel (Item)</th>
                <th class="px-4 py-3 text-right">Total Jumlah Wadah/Unit</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($rows as $r)
                <tr>
                    <td class="px-4 py-2.5 font-mono text-xs">{{ $r->code }}</td>
                    <td class="px-4 py-2.5 font-medium">{{ $r->name }}</td>
                    <td class="px-4 py-2.5 text-right">{{ $r->total_samples }}</td>
                    <td class="px-4 py-2.5 text-right">{{ $r->total_quantity }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="bg-slate-50 font-semibold border-t border-slate-200">
            <tr>
                <td colspan="2" class="px-4 py-3">Total Keseluruhan</td>
                <td class="px-4 py-3 text-right">{{ $rows->sum('total_samples') }}</td>
                <td class="px-4 py-3 text-right">{{ $rows->sum('total_quantity') }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection
