@extends('layouts.app')
@section('title', 'Laporan Aktivitas Petugas (#7)')
@section('header', 'Laporan #7: Aktivitas Petugas')

@section('content')
@include('reports._filter')

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-600 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Nama Petugas</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3 text-right">Diterima (Loket)</th>
                <th class="px-4 py-3 text-right">Diverifikasi</th>
                <th class="px-4 py-3 text-right">Ditolak</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($rows as $r)
                <tr>
                    <td class="px-4 py-2.5 font-medium">{{ $r->name }}</td>
                    <td class="px-4 py-2.5 text-slate-600">{{ $r->roleLabel() }}</td>
                    <td class="px-4 py-2.5 text-right">{{ $r->diterima_count }}</td>
                    <td class="px-4 py-2.5 text-right text-emerald-700 font-medium">{{ $r->diverifikasi_count }}</td>
                    <td class="px-4 py-2.5 text-right text-rose-700 font-medium">{{ $r->ditolak_count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
