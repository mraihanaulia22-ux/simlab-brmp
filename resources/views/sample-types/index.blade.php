@extends('layouts.app')

@section('title', 'Jenis Sampel - SIMLAB BRMP')
@section('header', 'Master Data Jenis Sampel')

@section('content')
@include('components.master-tabs')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 h-fit">
        <h2 class="text-sm font-semibold text-slate-800 mb-4">Tambah Jenis Sampel</h2>
        <form action="{{ route('sample-types.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Kode (misal: TNH)</label>
                <input type="text" name="code" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Jenis Sampel</label>
                <input type="text" name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white py-2 rounded-lg text-sm font-medium">Simpan</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Nama Jenis</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Terpakai</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($sampleTypes as $type)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $type->code }}</td>
                        <td class="px-4 py-3">{{ $type->name }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-0.5 rounded-full text-xs {{ $type->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-100 text-slate-500' }}">
                                {{ $type->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="px-4 py-3 text-slate-500">{{ $type->samples_count }} sampel</td>
                        <td class="px-4 py-3 text-right">
                            <form action="{{ route('sample-types.destroy', $type) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jenis sampel ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-rose-600 hover:underline text-xs">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
