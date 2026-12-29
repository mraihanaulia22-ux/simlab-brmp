@extends('layouts.app')

@section('title', 'Data Pelanggan - SIMLAB BRMP')
@section('header', 'Master Data Pelanggan / Instansi')

@section('content')
@include('components.master-tabs')

<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <form action="{{ route('customers.index') }}" method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, instansi, atau HP..."
               class="rounded-lg border border-slate-300 px-3 py-2 text-sm w-64">
        <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-lg text-sm">Cari</button>
    </form>
    <a href="{{ route('customers.create') }}" class="bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-2 rounded-lg text-sm font-medium">+ Tambah Pelanggan</a>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-600 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">Nama Pelanggan</th>
                <th class="px-4 py-3">Instansi</th>
                <th class="px-4 py-3">No. HP / Email</th>
                <th class="px-4 py-3">Total Registrasi</th>
                <th class="pr-3 py-3 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($customers as $customer)
                <tr>
                    <td class="px-4 py-3 font-medium text-slate-800">{{ $customer->name }}</td>
                    <td class="px-4 py-3 text-slate-600">{{ $customer->institution ?? '-' }}</td>
                    <td class="px-4 py-3 text-slate-600">
                        <div>{{ $customer->phone ?? '-' }}</div>
                        <div class="text-xs text-slate-400">{{ $customer->email ?? '' }}</div>
                    </td>
                    <td class="px-4 py-3">{{ $customer->registrations_count }} kali</td>
                    <td class="px-4 py-3 text-right space-x-2">
                        <a href="{{ route('customers.edit', $customer) }}" class="text-sky-700 hover:underline text-xs font-medium">Edit</a>
                        <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-rose-600 hover:underline text-xs font-medium">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="px-4 py-6 text-center text-slate-400">Belum ada data pelanggan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div>{{ $customers->links() }}</div>
@endsection
