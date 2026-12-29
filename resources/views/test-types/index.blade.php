@extends('layouts.app')

@section('title', 'Jenis Pengujian - SIMLAB BRMP')
@section('header', 'Master Data Jenis / Parameter Pengujian')

@section('content')
@include('components.master-tabs')

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="bg-white rounded-xl border border-slate-200 p-5 h-fit">
        <h2 class="text-sm font-semibold text-slate-800 mb-4">Tambah Parameter Pengujian</h2>
        <form action="{{ route('test-types.store') }}" method="POST" class="space-y-3">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Kode (misal: PH)</label>
                <input type="text" name="code" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm uppercase">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Kelompok Jenis Sampel</label>
                <select name="category" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm bg-white">
                    <option value="">-- Umum / Semua --</option>
                    @foreach(\App\Models\TestType::CATEGORIES as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nama Parameter Uji</label>
                <input type="text" name="name" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Satuan (opsional)</label>
                <input type="text" name="unit" placeholder="%, ppm, pH..." class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <button type="submit" class="w-full bg-emerald-700 hover:bg-emerald-800 text-white py-2 rounded-lg text-sm font-medium">Simpan</button>
        </form>
    </div>

    <div class="lg:col-span-2 bg-white rounded-xl border border-slate-200 overflow-hidden">
        <table class="w-full text-sm text-left">
            <thead class="bg-slate-50 text-xs text-slate-600 border-b border-slate-200">
                <tr>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Kelompok</th>
                    <th class="px-4 py-3">Parameter Uji</th>
                    <th class="px-4 py-3">Satuan</th>
                    <th class="px-4 py-3">Terpakai</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($testTypes as $test)
                    <tr>
                        <td class="px-4 py-3 font-mono text-xs font-semibold whitespace-nowrap">{{ $test->code }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-50 text-emerald-800 border border-emerald-200/70">{{ $test->categoryLabel() }}</span>
                        </td>
                        <td class="px-4 py-3">{{ $test->name }}</td>
                        <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ $test->unit ?? '-' }}</td>
                        <td class="px-4 py-3 text-slate-500 whitespace-nowrap">{{ $test->samples_count }} sampel</td>
                        <td class="px-4 py-3 text-right">
                            <form action="{{ route('test-types.destroy', $test) }}" method="POST" class="inline" onsubmit="return confirm('Hapus jenis pengujian ini?')">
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
