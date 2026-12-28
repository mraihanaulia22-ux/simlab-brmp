<div class="inline-flex items-center justify-center gap-1.5 whitespace-nowrap">
@if($sample->status === 'menunggu_verifikasi')
    <form action="{{ route('samples.update-status', $sample) }}" method="POST" class="inline">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="diterima">
        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#145a3a] hover:bg-[#0f462d] text-white text-xs font-medium transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
            Terima
        </button>
    </form>
    <form action="{{ route('samples.update-status', $sample) }}" method="POST" class="inline" onsubmit="return confirm('Tolak sampel ini?')">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="ditolak">
        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-medium transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            Tolak
        </button>
    </form>
@elseif($sample->status === 'diterima')
    <form action="{{ route('samples.update-status', $sample) }}" method="POST" class="inline">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="dalam_pengujian">
        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1 rounded-full border border-slate-300 bg-white hover:border-[#145a3a] hover:text-[#145a3a] text-slate-700 text-xs font-medium transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/></svg>
            Mulai Uji
        </button>
    </form>
@elseif($sample->status === 'dalam_pengujian')
    <form action="{{ route('samples.update-status', $sample) }}" method="POST" class="inline">
        @csrf @method('PATCH')
        <input type="hidden" name="status" value="selesai">
        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-[#145a3a] hover:bg-[#0f462d] text-white text-xs font-medium transition">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            Selesai
        </button>
    </form>
@else
    <span class="text-xs text-slate-400">—</span>
@endif
</div>
