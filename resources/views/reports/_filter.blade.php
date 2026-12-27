<div class="flex flex-wrap items-center justify-between gap-2">
    <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600 hover:text-[#145a3a] transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 17l-5-5m0 0l5-5m-5 5h12"/></svg>
        Kembali ke Pusat Laporan
    </a>
</div>

<form method="GET" class="bg-white rounded-2xl border border-slate-200/80 p-4 flex flex-wrap items-end justify-between gap-3">
    <div class="flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-[11px] font-medium text-slate-500 mb-1">Dari Tanggal</label>
            <input type="date" name="start_date" value="{{ $start->format('Y-m-d') }}" class="rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5 text-sm focus:outline-none focus:border-[#145a3a]">
        </div>
        <div>
            <label class="block text-[11px] font-medium text-slate-500 mb-1">Sampai Tanggal</label>
            <input type="date" name="end_date" value="{{ $end->format('Y-m-d') }}" class="rounded-xl border border-slate-200 bg-slate-50/70 px-3 py-1.5 text-sm focus:outline-none focus:border-[#145a3a]">
        </div>
        {{ $slot ?? '' }}
        <button type="submit" class="inline-flex items-center gap-1.5 bg-slate-900 hover:bg-slate-800 text-white px-4 py-1.5 rounded-full text-xs font-semibold transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/></svg>
            Tampilkan
        </button>
    </div>
    <div class="flex gap-2">
        <a href="{{ request()->fullUrlWithQuery(['export' => 'pdf']) }}" target="_blank"
           class="inline-flex items-center gap-1.5 bg-white border border-slate-200 hover:border-slate-400 text-slate-700 px-3.5 py-1.5 rounded-full text-xs font-semibold transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            Export PDF
        </a>
        <a href="{{ request()->fullUrlWithQuery(['export' => 'csv']) }}"
           class="inline-flex items-center gap-1.5 bg-[#145a3a] hover:bg-[#0f462d] text-white px-3.5 py-1.5 rounded-full text-xs font-semibold transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
            Export Excel (CSV)
        </a>
    </div>
</form>
