{{-- Halaman detail 1 registrasi penerimaan sampel beserta daftar sampel & tombol cetak PDF #10 --}}
@extends('layouts.app')

@section('title', 'Detail Registrasi ' . $registration->registration_number)
@section('header', 'Detail Penerimaan Sampel: ' . $registration->registration_number)

@section('content')
<div class="flex flex-wrap items-center justify-between gap-3">
    <a href="{{ route('registrations.index') }}" class="text-sm text-slate-600 hover:text-slate-900">&larr; Kembali ke Daftar</a>
    <a href="{{ route('registrations.receipt', $registration) }}" target="_blank"
       class="bg-emerald-700 hover:bg-emerald-800 text-white px-4 py-2 rounded-lg text-sm font-medium">
        Cetak Bukti Penerimaan Sampel (PDF #10)
    </a>
</div>

<div class="bg-white rounded-xl border border-slate-200 p-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
    <div>
        <div class="text-xs text-slate-400">No. Order</div>
        <div class="font-bold text-emerald-800 text-base">{{ $registration->registration_number }}</div>
    </div>
    <div>
        <div class="text-xs text-slate-400">Tanggal & Jam Penerimaan</div>
        <div class="font-medium">{{ $registration->received_at->format('d F Y, H:i') }}</div>
    </div>
    <div>
        <div class="text-xs text-slate-400">Pelanggan / Instansi</div>
        <div class="font-medium">{{ $registration->customer->name }}</div>
        <div class="text-xs text-slate-500">{{ $registration->customer->institution ?? '-' }} &bull; {{ $registration->customer->phone ?? '-' }}</div>
    </div>
    <div>
        <div class="text-xs text-slate-400">Petugas Penerima</div>
        <div class="font-medium">{{ $registration->receiver->name }}</div>
        @if($registration->project_title)
            <div class="text-xs text-slate-600 mt-1"><span class="font-semibold">Judul Penelitian/Proyek:</span> {{ $registration->project_title }}</div>
        @endif
        @if($registration->notes)
            <div class="text-xs text-slate-500 mt-1">Catatan: {{ $registration->notes }}</div>
        @endif
    </div>
</div>

<div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 border-b border-slate-100 font-semibold text-sm text-slate-800">Daftar Sampel yang Diterima</div>
    <table class="w-full text-sm text-left">
        <thead class="bg-slate-50 text-xs text-slate-600 border-b border-slate-200">
            <tr>
                <th class="px-4 py-3">No. Lab</th>
                <th class="px-4 py-3">Kode Pelanggan</th>
                <th class="px-4 py-3">Jenis</th>
                <th class="px-4 py-3">Identitas Sampel</th>
                <th class="px-4 py-3">Jumlah</th>
                <th class="px-4 py-3">Pengujian Diminta</th>
                <th class="px-4 py-3 text-right">Biaya</th>
                <th class="px-4 py-3">Status</th>
                @if(in_array(auth()->user()->role, ['admin', 'analis']))
                    <th class="px-4 py-3 text-center whitespace-nowrap">Ubah Status</th>
                @endif
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @foreach($registration->samples as $sample)
                <tr>
                    <td class="px-4 py-3 font-mono text-xs font-semibold">{{ $sample->sample_code }}</td>
                    <td class="px-4 py-3 text-xs text-slate-600">{{ $sample->customer_sample_code ?: '-' }}</td>
                    <td class="px-4 py-3">{{ $sample->sampleType->name }}</td>
                    <td class="px-4 py-3 font-medium">
                        <div>{{ $sample->sample_name }}</div>
                        @php
                            $metaParts = array_filter([
                                $sample->weight_grams ? rtrim(rtrim(number_format($sample->weight_grams, 2, ',', '.'), '0'), ',') . ' g' : null,
                                $sample->packaging ? 'Kemasan: ' . $sample->packaging : null,
                                $sample->condition ? 'Kondisi: ' . $sample->condition : null,
                            ]);
                            $originParts = array_filter([
                                $sample->origin_village ? 'Ds. ' . $sample->origin_village : null,
                                $sample->origin_district ? 'Kec. ' . $sample->origin_district : null,
                                $sample->origin_regency ? 'Kab. ' . $sample->origin_regency : null,
                                $sample->origin_province,
                                $sample->origin_gps ? 'GPS: ' . $sample->origin_gps : null,
                            ]);
                        @endphp
                        @if(count($metaParts) > 0)
                            <div class="text-[11px] font-normal text-slate-500 mt-0.5">{{ implode(' • ', $metaParts) }}</div>
                        @endif
                        @if(count($originParts) > 0)
                            <div class="text-[11px] font-normal text-slate-400 mt-0.5">{{ implode(', ', $originParts) }}</div>
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ $sample->quantity }} {{ $sample->unit }}</td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1">
                            @foreach($sample->testTypes as $test)
                                <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-700 text-xs">{{ $test->name }}</span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-4 py-3 text-right text-xs font-medium text-slate-700 whitespace-nowrap">
                        {{ $sample->price !== null ? 'Rp ' . number_format($sample->price, 0, ',', '.') : '-' }}
                    </td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <span class="inline-flex items-center whitespace-nowrap px-2.5 py-0.5 rounded-full text-xs border {{ $sample->statusBadgeClass() }}">
                            {{ $sample->statusLabel() }}
                        </span>
                    </td>
                    @if(in_array(auth()->user()->role, ['admin', 'analis']))
                        <td class="px-4 py-3 text-center whitespace-nowrap">
                            @include('samples._status_actions', ['sample' => $sample])
                        </td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@php
    $remainingAmount = max(0, $registration->total_price - $registration->paid_amount);
@endphp

<!-- Ringkasan & Update Pembayaran Manual -->
<div class="bg-white rounded-xl border border-slate-200 p-6 space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-3">
        <div>
            <h2 class="text-sm font-semibold text-slate-900">Ringkasan Pembayaran</h2>
            <p class="text-xs text-slate-500">Biaya manual per sampel yang dijumlahkan otomatis per registrasi.</p>
        </div>
        <span class="inline-flex items-center whitespace-nowrap px-3 py-1 rounded-full text-xs font-semibold border {{ $registration->paymentStatusBadgeClass() }}">
            {{ $registration->paymentStatusLabel() }}
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
        <div class="p-3.5 rounded-xl bg-slate-50 border border-slate-200/70">
            <div class="text-xs text-slate-500">Total Biaya</div>
            <div class="text-lg font-bold text-slate-900">Rp {{ number_format($registration->total_price, 0, ',', '.') }}</div>
        </div>
        <div class="p-3.5 rounded-xl bg-emerald-50/70 border border-emerald-200/70">
            <div class="text-xs text-emerald-700">Sudah Dibayar</div>
            <div class="text-lg font-bold text-emerald-800">Rp {{ number_format($registration->paid_amount, 0, ',', '.') }}</div>
            @if($registration->paid_at)
                <div class="text-[11px] text-emerald-700/80 mt-0.5">{{ $registration->paid_at->format('d/m/Y H:i') }}</div>
            @endif
        </div>
        <div class="p-3.5 rounded-xl bg-amber-50/70 border border-amber-200/70">
            <div class="text-xs text-amber-700">Sisa Pembayaran</div>
            <div class="text-lg font-bold text-amber-800">Rp {{ number_format($remainingAmount, 0, ',', '.') }}</div>
        </div>
    </div>

    @if($registration->payment_notes)
        <div class="text-xs text-slate-600 bg-slate-50 rounded-lg px-3.5 py-2 border border-slate-200/70">
            <span class="font-semibold text-slate-700">Catatan Pembayaran:</span> {{ $registration->payment_notes }}
        </div>
    @endif

    @if(in_array(auth()->user()->role, ['admin', 'petugas_penerima']))
        <form action="{{ route('registrations.update-payment', $registration) }}" method="POST" class="pt-3 border-t border-slate-100 grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            @csrf
            @method('PATCH')
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Status Pembayaran *</label>
                <select name="payment_status" required class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
                    @foreach(\App\Models\SampleRegistration::PAYMENT_STATUSES as $key => $label)
                        <option value="{{ $key }}" {{ $registration->payment_status === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Nominal Dibayar (Rp)</label>
                <input type="text" inputmode="numeric" name="paid_amount" value="{{ old('paid_amount', $registration->paid_amount) ? number_format((int) preg_replace('/\D/', '', (string) old('paid_amount', $registration->paid_amount)), 0, ',', '.') : '' }}" placeholder="Contoh: 100.000" oninput="const d = this.value.replace(/\D/g, ''); this.value = d ? parseInt(d, 10).toLocaleString('id-ID') : '';" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Bayar</label>
                <input type="datetime-local" name="paid_at" value="{{ old('paid_at', $registration->paid_at ? $registration->paid_at->format('Y-m-d\TH:i') : now()->format('Y-m-d\TH:i')) }}" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
            </div>
            <div>
                <button type="submit" class="w-full bg-[#145a3a] hover:bg-[#0f462d] text-white px-4 py-2 rounded-lg text-sm font-medium transition">
                    Simpan Pembayaran
                </button>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Selesai Analisis (Opsional)</label>
                <input type="date" name="analysis_completed_at" value="{{ old('analysis_completed_at', $registration->analysis_completed_at?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-slate-700 mb-1">Tanggal Penerimaan LHU (Opsional)</label>
                <input type="date" name="lhu_received_at" value="{{ old('lhu_received_at', $registration->lhu_received_at?->format('Y-m-d')) }}" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
            </div>
            <div class="md:col-span-4">
                <label class="block text-xs font-medium text-slate-700 mb-1">Catatan Pembayaran (Opsional)</label>
                <input type="text" name="payment_notes" value="{{ old('payment_notes', $registration->payment_notes) }}" placeholder="Misal: Transfer BRI / Tunai di loket / No. kwitansi" class="w-full rounded-lg border border-slate-200 bg-white px-3 py-2 text-sm">
            </div>
        </form>
    @endif
</div>
@endsection
