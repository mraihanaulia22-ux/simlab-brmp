@extends('layouts.app')
@section('title', 'Laporan Berdasarkan Jenis Sampel (#5)')
@section('header', 'Laporan #5: Berdasarkan Jenis Sampel')

@section('content')
@include('reports._filter')

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-600 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Kode</th>
                <th class="px-4 py-3">Jenis Sampel</th>
                <th class="px-4 py-3 text-right">Jumlah Sampel</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($rows as $r)
                <tr>
                    <td class="px-4 py-2.5 font-mono text-xs">{{ $r->code }}</td>
                    <td class="px-4 py-2.5 font-medium">{{ $r->name }}</td>
                    <td class="px-4 py-2.5 text-right font-semibold">{{ $r->total_samples }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot class="bg-slate-50 font-semibold border-t border-slate-200">
            <tr>
                <td colspan="2" class="px-4 py-3">Total Sampel</td>
                <td class="px-4 py-3 text-right">{{ $rows->sum('total_samples') }}</td>
            </tr>
        </tfoot>
    </table>
</div>
@endsection
