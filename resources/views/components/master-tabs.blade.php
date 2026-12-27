<div class="bg-white rounded-2xl border border-slate-200/80 p-1.5 inline-flex flex-wrap gap-1 text-xs font-semibold">
    <a href="{{ route('customers.index') }}"
       class="inline-flex items-center gap-2 px-4 py-2 rounded-xl transition {{ request()->routeIs('customers.*') ? 'bg-[#145a3a] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
        Pelanggan
    </a>
    @if(auth()->user()->isAdmin())
        <a href="{{ route('sample-types.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl transition {{ request()->routeIs('sample-types.*') ? 'bg-[#145a3a] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5a2 2 0 011.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A2 2 0 013 12V7a4 4 0 014-4z"/></svg>
            Jenis Sampel
        </a>
        <a href="{{ route('test-types.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl transition {{ request()->routeIs('test-types.*') ? 'bg-[#145a3a] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
            Jenis Pengujian
        </a>
        <a href="{{ route('users.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-xl transition {{ request()->routeIs('users.*') ? 'bg-[#145a3a] text-white shadow-xs' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197"/></svg>
            Petugas / User
        </a>
    @endif
</div>
