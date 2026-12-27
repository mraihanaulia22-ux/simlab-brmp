<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMLAB BRMP Lahan Rawa')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        h1, h2, h3, .font-heading { font-family: 'Poppins', 'Plus Jakarta Sans', system-ui, sans-serif; }
        .lab-card-dark {
            background:
                radial-gradient(circle at 85% 15%, rgba(52, 211, 153, 0.22), transparent 50%),
                linear-gradient(155deg, #0b2e1e 0%, #145a3a 100%);
        }
        .nav-active {
            background: linear-gradient(135deg, #145a3a 0%, #1b734b 100%);
            color: #ffffff;
            font-weight: 600;
            box-shadow: 0 6px 14px -6px rgba(20, 90, 58, 0.55);
        }
        /* Animasi halus untuk panel custom dropdown */
        .custom-select-menu {
            opacity: 0;
            transform: translateY(-4px) scale(0.98);
            pointer-events: none;
            transition: opacity 150ms ease, transform 150ms ease;
        }
        .custom-select-menu.is-open {
            opacity: 1;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
    </style>
    @stack('styles')
</head>
<body class="bg-[#f4f6f5] text-slate-800 antialiased">

<!-- Lapisan Gelap Sidebar Mobile -->
<div id="sidebarOverlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/30 backdrop-blur-[1px] z-30 hidden lg:hidden"></div>

<div class="min-h-screen flex">
    <!-- Sidebar Minimalis 6 Menu -->
    <aside id="sidebar" class="fixed lg:sticky top-0 left-0 z-40 h-screen w-[244px] bg-white border-r border-slate-200/80 flex flex-col shrink-0 -translate-x-full lg:translate-x-0 transition-transform duration-200">
        <!-- Logo & Nama Aplikasi -->
        <div class="px-5 py-6 flex items-center gap-3">
            <img src="{{ asset('images/logo-brmp.jpg') }}" alt="Logo BRMP" class="w-10 h-10 rounded-xl object-cover border border-slate-200 bg-white shrink-0">
            <div class="min-w-0">
                <div class="font-heading text-sm font-bold text-slate-900 leading-tight">SIMLAB BRMP</div>
                <div class="text-[11px] text-slate-400 truncate">Lab Pengujian Lahan Rawa</div>
            </div>
        </div>

        <!-- 5 Menu Utama -->
        <nav class="flex-1 px-3 space-y-1.5 text-[13.5px]">
            @php $active = request()->routeIs('dashboard'); @endphp
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $active ? 'nav-active' : 'text-slate-600 hover:bg-emerald-50/70 hover:text-[#145a3a] hover:translate-x-0.5' }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                <span>Dashboard</span>
            </a>

            @php $active = request()->routeIs('registrations.*'); @endphp
            <a href="{{ route('registrations.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $active ? 'nav-active' : 'text-slate-600 hover:bg-emerald-50/70 hover:text-[#145a3a] hover:translate-x-0.5' }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                <span>Registrasi Sampel</span>
            </a>

            @php $active = request()->routeIs('samples.*'); @endphp
            <a href="{{ route('samples.index') }}" class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $active ? 'nav-active' : 'text-slate-600 hover:bg-emerald-50/70 hover:text-[#145a3a] hover:translate-x-0.5' }}">
                <span class="flex items-center gap-3 min-w-0">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="truncate">Verifikasi & Status</span>
                </span>
                @if(($pendingVerificationCount ?? 0) > 0)
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $active ? 'bg-white text-[#145a3a]' : 'bg-[#145a3a] text-white' }}">{{ $pendingVerificationCount }}</span>
                @endif
            </a>

            @php $active = request()->routeIs('customers.*', 'sample-types.*', 'test-types.*', 'users.*'); @endphp
            <a href="{{ route('customers.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $active ? 'nav-active' : 'text-slate-600 hover:bg-emerald-50/70 hover:text-[#145a3a] hover:translate-x-0.5' }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 10h16M4 14h16M4 18h16"/></svg>
                <span>Master Data</span>
            </a>

            @php $active = request()->routeIs('reports.*'); @endphp
            <a href="{{ route('reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl transition-all duration-150 {{ $active ? 'nav-active' : 'text-slate-600 hover:bg-emerald-50/70 hover:text-[#145a3a] hover:translate-x-0.5' }}">
                <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-6m4 6V7m4 10v-3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                <span>Laporan</span>
            </a>
        </nav>

        <!-- Menu ke-6: Tombol Keluar (Selalu Terlihat) -->
        <div class="px-3 py-4 border-t border-slate-100">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13.5px] text-slate-600 hover:bg-rose-50 hover:text-rose-700 hover:translate-x-0.5 transition-all duration-150">
                    <svg class="w-[18px] h-[18px] shrink-0" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    <span>Keluar</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- Area Konten Utama -->
    <div class="flex-1 flex flex-col min-w-0">
        <!-- Bilah Atas (Topbar) -->
        <header class="sticky top-0 z-20 bg-[#f4f6f5]/90 backdrop-blur border-b border-slate-200/70 px-4 lg:px-7 py-3.5 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 flex-1 min-w-0">
                <button type="button" onclick="toggleSidebar()" class="lg:hidden p-2 rounded-xl bg-white border border-slate-200 text-slate-600" aria-label="Menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <form action="{{ route('samples.index') }}" method="GET" class="relative w-full max-w-sm hidden sm:block">
                    <svg class="w-4 h-4 text-slate-400 absolute left-3.5 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path stroke-linecap="round" d="M21 21l-4.35-4.35"/></svg>
                    <input id="globalSearch" type="text" name="search" placeholder="Cari kode sampel atau no. registrasi..."
                           class="w-full rounded-full bg-white border border-slate-200/90 pl-10 pr-16 py-2 text-xs text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-[#145a3a] focus:ring-4 focus:ring-emerald-900/5 transition">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[10px] font-medium text-slate-400 bg-slate-100 px-1.5 py-0.5 rounded">Ctrl K</span>
                </form>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                <div class="relative" id="notifWrapper">
                    <button type="button" onclick="toggleNotifDropdown(event)" title="Notifikasi"
                            class="relative w-9 h-9 rounded-full bg-white border border-slate-200/90 flex items-center justify-center text-slate-600 hover:border-[#145a3a] hover:text-[#145a3a] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/></svg>
                        @if(($pendingVerificationCount ?? 0) > 0)
                            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 rounded-full bg-[#145a3a] text-white text-[10px] font-bold flex items-center justify-center ring-2 ring-[#f4f6f5]">
                                {{ $pendingVerificationCount }}
                            </span>
                        @endif
                    </button>

                    <!-- Dropdown Notifikasi -->
                    <div id="notifDropdown" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-2xl border border-slate-200/80 shadow-xl z-50 overflow-hidden">
                        <div class="px-4 py-3 border-b border-slate-100 flex items-center justify-between">
                            <span class="text-xs font-bold text-slate-900">Notifikasi Verifikasi</span>
                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-[#145a3a] text-[10px] font-semibold">
                                {{ $pendingVerificationCount ?? 0 }} menunggu
                            </span>
                        </div>
                        <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                            @forelse($pendingNotifications ?? [] as $item)
                                <a href="{{ route('registrations.show', $item->registration) }}" class="block px-4 py-3 hover:bg-slate-50 transition">
                                    <div class="flex items-start gap-2.5">
                                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-700 font-bold text-[10px] flex items-center justify-center shrink-0 mt-0.5">
                                            {{ $item->sampleType->code }}
                                        </span>
                                        <div class="min-w-0">
                                            <div class="text-xs font-semibold text-slate-800 truncate">{{ $item->sample_name }}</div>
                                            <div class="text-[11px] text-slate-500 truncate">{{ $item->sample_code }} &bull; {{ $item->registration->customer->name }}</div>
                                            <div class="text-[10px] text-slate-400 mt-0.5">Menunggu verifikasi &bull; {{ $item->created_at->diffForHumans() }}</div>
                                        </div>
                                    </div>
                                </a>
                            @empty
                                <div class="px-4 py-6 text-center text-xs text-slate-400">
                                    Tidak ada sampel menunggu verifikasi.
                                </div>
                            @endforelse
                        </div>
                        <a href="{{ route('samples.index', ['status' => 'menunggu_verifikasi']) }}" class="block px-4 py-2.5 bg-slate-50 border-t border-slate-100 text-center text-xs font-semibold text-[#145a3a] hover:bg-emerald-50/70 transition">
                            Lihat semua antrian verifikasi
                        </a>
                    </div>
                </div>

                <a href="{{ route('profile.edit') }}" title="Profil & Tanda Tangan"
                   class="flex items-center gap-2.5 bg-white border border-slate-200/90 rounded-full pl-1.5 pr-3.5 py-1 hover:border-[#145a3a]/40 transition">
                    <span class="w-7 h-7 rounded-full bg-[#145a3a] text-white text-xs font-semibold flex items-center justify-center">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </span>
                    <div class="hidden md:block leading-tight">
                        <div class="text-xs font-semibold text-slate-800">{{ auth()->user()->name }}</div>
                        <div class="text-[10px] text-slate-400">{{ auth()->user()->roleLabel() }}</div>
                    </div>
                </a>
            </div>
        </header>

        <!-- Isi Halaman -->
        <main class="flex-1 p-4 lg:p-7 space-y-5 max-w-[1380px] w-full mx-auto">
            @hasSection('header')
                @if(!request()->routeIs('dashboard'))
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div>
                            <h1 class="text-xl font-bold text-slate-900 tracking-tight">@yield('header')</h1>
                            @hasSection('subheader')
                                <p class="text-xs text-slate-500 mt-0.5">@yield('subheader')</p>
                            @endif
                        </div>
                        @yield('header_actions')
                    </div>
                @endif
            @endif

            @if($errors->any())
                <div class="rounded-2xl bg-rose-50 border border-rose-200/80 text-rose-700 px-4 py-3 text-xs flex items-start gap-2.5">
                    <svg class="w-4 h-4 shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    <ul class="list-disc list-inside space-y-0.5 font-medium">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>

<!-- Notifikasi Toast Mengambang -->
@if(session('success') || session('error'))
    <div id="toastAlert" class="fixed bottom-5 right-5 z-50 max-w-sm rounded-2xl px-4 py-3 shadow-lg border bg-white flex items-center gap-3 text-sm transition-all duration-300 {{ session('success') ? 'border-emerald-200 text-slate-800' : 'border-rose-200 text-rose-800' }}">
        @if(session('success'))
            <svg class="w-5 h-5 text-[#145a3a] shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        @else
            <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        @endif
        <span class="text-xs font-medium">{{ session('success') ?? session('error') }}</span>
        <button type="button" onclick="this.parentElement.remove()" class="text-slate-400 hover:text-slate-600 p-0.5 ml-1" aria-label="Tutup">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
        </button>
    </div>
@endif

<script>
// Membuka / menutup menu sidebar saat dibuka dari layar HP (mobile).
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('-translate-x-full');
    document.getElementById('sidebarOverlay').classList.toggle('hidden');
}

// Membuka / menutup dropdown notifikasi saat ikon lonceng ditekan.
function toggleNotifDropdown(e) {
    e.stopPropagation();
    document.getElementById('notifDropdown').classList.toggle('hidden');
}

// Otomatis menutup dropdown notifikasi jika user mengklik area lain di luar dropdown.
document.addEventListener('click', function (e) {
    const wrapper = document.getElementById('notifWrapper');
    const dropdown = document.getElementById('notifDropdown');
    if (wrapper && dropdown && !wrapper.contains(e.target)) {
        dropdown.classList.add('hidden');
    }
});

// Shortcut keyboard Ctrl+K untuk langsung fokus ke kolom pencarian di topbar.
document.addEventListener('keydown', function (e) {
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        const search = document.getElementById('globalSearch');
        if (search) search.focus();
    }
});

// Menghilangkan notifikasi toast otomatis setelah 4,5 detik.
const toast = document.getElementById('toastAlert');
if (toast) {
    setTimeout(() => {
        toast.style.opacity = '0';
        toast.style.transform = 'translateY(8px)';
        setTimeout(() => toast.remove(), 300);
    }, 4500);
}

// Menutup semua panel custom dropdown yang sedang terbuka (kecuali yang diklik).
function closeAllCustomSelects(exceptWrapper = null) {
    document.querySelectorAll('.custom-select-wrapper').forEach(wrapper => {
        if (wrapper === exceptWrapper) return;
        wrapper.querySelector('.custom-select-menu').classList.remove('is-open');
        wrapper.querySelector('.custom-select-arrow').classList.remove('rotate-180');
        wrapper.querySelector('.custom-select-trigger').setAttribute('aria-expanded', 'false');
    });
}

// Mengubah semua elemen <select> bawaan browser menjadi dropdown yang rounded & halus.
// Elemen <select> asli tetap ada (disembunyikan) agar submit form Laravel berjalan normal.
function initCustomSelects(scope = document) {
    scope.querySelectorAll('select:not([data-custom-ready])').forEach(select => {
        select.dataset.customReady = '1';
        select.classList.add('hidden');

        // Buat pembungkus utama
        const wrapper = document.createElement('div');
        wrapper.className = 'custom-select-wrapper relative w-full';
        select.parentNode.insertBefore(wrapper, select);
        wrapper.appendChild(select);

        // Tombol utama dropdown (tetap putih bersih & teks gelap)
        const trigger = document.createElement('button');
        trigger.type = 'button';
        trigger.setAttribute('aria-haspopup', 'listbox');
        trigger.setAttribute('aria-expanded', 'false');
        trigger.className = 'custom-select-trigger w-full flex items-center justify-between gap-2 rounded-xl border border-slate-200 bg-white hover:border-slate-300 focus:border-[#145a3a] focus:outline-none focus:ring-4 focus:ring-emerald-900/5 px-3.5 py-2 text-sm text-slate-800 text-left transition';

        const labelSpan = document.createElement('span');
        labelSpan.className = 'truncate';

        const arrow = document.createElement('span');
        arrow.className = 'custom-select-arrow shrink-0 text-slate-400 transition-transform duration-150';
        arrow.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>';

        trigger.appendChild(labelSpan);
        trigger.appendChild(arrow);
        wrapper.appendChild(trigger);

        // Panel daftar opsi (rounded, shadow halus, & hanya opsi terpilih yang berwarna emerald)
        const menu = document.createElement('div');
        menu.setAttribute('role', 'listbox');
        menu.className = 'custom-select-menu absolute left-0 right-0 mt-1.5 bg-white border border-slate-200/90 rounded-2xl shadow-lg p-1.5 z-40 max-h-60 overflow-y-auto min-w-[160px]';
        wrapper.appendChild(menu);

        const renderOptions = () => {
            menu.innerHTML = '';
            const selectedOption = select.options[select.selectedIndex];
            labelSpan.textContent = selectedOption ? selectedOption.textContent.trim() : '-- Pilih --';

            Array.from(select.options).forEach((opt, idx) => {
                const isSelected = idx === select.selectedIndex;
                const item = document.createElement('button');
                item.type = 'button';
                item.setAttribute('role', 'option');
                item.setAttribute('aria-selected', isSelected ? 'true' : 'false');
                item.className = isSelected
                    ? 'w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-sm bg-emerald-50 text-[#145a3a] font-semibold text-left transition'
                    : 'w-full flex items-center justify-between gap-2 px-3 py-2 rounded-xl text-sm text-slate-800 hover:bg-slate-100 text-left transition';

                const text = document.createElement('span');
                text.className = 'truncate';
                text.textContent = opt.textContent.trim();
                item.appendChild(text);

                if (isSelected) {
                    const check = document.createElement('span');
                    check.className = 'shrink-0 text-[#145a3a]';
                    check.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>';
                    item.appendChild(check);
                }

                item.addEventListener('click', () => {
                    select.selectedIndex = idx;
                    select.dispatchEvent(new Event('change', { bubbles: true }));
                    renderOptions();
                    closeAllCustomSelects();
                });

                menu.appendChild(item);
            });
        };

        renderOptions();

        // Buka / tutup panel saat tombol dropdown diklik
        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const isOpen = menu.classList.contains('is-open');
            closeAllCustomSelects(wrapper);
            menu.classList.toggle('is-open', !isOpen);
            arrow.classList.toggle('rotate-180', !isOpen);
            trigger.setAttribute('aria-expanded', !isOpen ? 'true' : 'false');
        });
    });
}

// Tutup dropdown saat klik di luar area atau menekan tombol Escape.
document.addEventListener('click', () => closeAllCustomSelects());
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeAllCustomSelects();
});

// Jalankan otomatis saat halaman selesai dimuat.
document.addEventListener('DOMContentLoaded', () => initCustomSelects());
</script>
@stack('scripts')
</body>
</html>
