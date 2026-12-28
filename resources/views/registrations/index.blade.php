@extends('layouts.app')

@section('title', 'Daftar Registrasi Sampel - SIMLAB BRMP')
@section('header', 'Registrasi Sampel')
@section('subheader', 'Daftar penerimaan sampel masuk dan cetak ulang Bukti Penerimaan Sampel (#10).')

@section('header_actions')
    @if(in_array(auth()->user()->role, ['admin', 'petugas_penerima']))
        <a href="{{ route('registrations.create') }}"
           class="inline-flex items-center gap-1.5 bg-[#145a3a] hover:bg-[#0f462d] text-white px-4 py-2 rounded-full text-xs font-semibold shadow-xs transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Penerimaan Baru
        </a>
    @endif
@endsection

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <form action="{{ route('registrations.index') }}" method="GET" class="flex gap-2">
        <input type="text" name="search" value="{{ $search }}" placeholder="Cari No. Order atau pelanggan..."
               class="rounded-full bg-white border border-slate-200 px-4 py-2 text-xs w-72 focus:outline-none focus:border-[#145a3a]">
        <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white px-4 py-2 rounded-full text-xs font-semibold transition">Cari</button>
    </form>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 overflow-x-auto">
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50/80 text-xs text-slate-500 border-b border-slate-200/80">
            <tr>
                <th class="px-4 py-3 font-semibold">No. Order</th>
                <th class="px-4 py-3 font-semibold">Tgl Penerimaan</th>
                <th class="px-4 py-3 font-semibold">Pelanggan / Instansi</th>
                <th class="px-4 py-3 font-semibold">Jumlah Sampel</th>
                <th class="px-4 py-3 font-semibold">Total Biaya</th>
                <th class="px-4 py-3 font-semibold">Pembayaran</th>
                <th class="px-4 py-3 font-semibold">Petugas Penerima</th>
                <th class="px-4 py-3 font-semibold text-right">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($registrations as $reg)
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="px-4 py-3 font-semibold text-[#145a3a]">{{ $reg->registration_number }}</td>
                    <td class="px-4 py-3 text-slate-600 text-xs">{{ $reg->received_at->format('d/m/Y H:i') }}</td>
                    <td class="px-4 py-3">
                        <div class="font-medium text-slate-800">{{ $reg->customer->name }}</div>
                        <div class="text-xs text-slate-400">{{ $reg->customer->institution ?? '-' }}</div>
                    </td>
                    <td class="px-4 py-3 text-slate-700">{{ $reg->samples->count() }} sampel</td>
                    <td class="px-4 py-3 text-slate-700 text-xs font-medium whitespace-nowrap">
                        {{ $reg->total_price > 0 ? 'Rp ' . number_format($reg->total_price, 0, ',', '.') : '-' }}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-[11px] font-medium border {{ $reg->paymentStatusBadgeClass() }}">
                            {{ $reg->paymentStatusLabel() }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-slate-600">{{ $reg->receiver->name }}</td>
                    <td class="px-4 py-3 text-right space-x-1.5 whitespace-nowrap">
                        <a href="{{ route('registrations.show', $reg) }}"
                           class="inline-flex items-center gap-1 px-3 py-1 rounded-full border border-slate-200 bg-white hover:border-[#145a3a] hover:text-[#145a3a] text-slate-700 text-xs font-medium transition">
                            Detail
                        </a>
                        <a href="{{ route('registrations.receipt', $reg) }}" target="_blank"
                           class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#145a3a] hover:bg-[#0f462d] text-white text-xs font-medium transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6v-8z"/></svg>
                            PDF #10
                        </a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="px-4 py-10 text-center text-xs text-slate-400">Belum ada data registrasi sampel.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div>{{ $registrations->links() }}</div>
@endsection
