<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SIMLAB BRMP Lahan Rawa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }
        h1, h2, h3, .font-heading { font-family: 'Poppins', 'Plus Jakarta Sans', system-ui, sans-serif; }
        .login-gradient {
            background:
                radial-gradient(circle at 20% 20%, rgba(52, 211, 153, 0.25), transparent 45%),
                radial-gradient(circle at 80% 80%, rgba(6, 78, 59, 0.7), transparent 55%),
                linear-gradient(150deg, #0d3b26 0%, #145a3a 52%, #1d7a4f 100%);
        }
    </style>
</head>
<body class="bg-[#f4f6f5] text-slate-800 min-h-screen flex items-center justify-center p-4 lg:p-6">
<div class="w-full max-w-5xl bg-white rounded-[28px] shadow-[0_20px_60px_-15px_rgba(15,23,42,0.12)] border border-slate-200/70 p-3 grid grid-cols-1 lg:grid-cols-12 gap-3 min-h-[600px]">

    <!-- Panel Visual Kiri -->
    <div class="hidden lg:flex lg:col-span-6 login-gradient rounded-[22px] p-8 flex-col justify-between text-white relative overflow-hidden">
        <!-- Logo & Nama Aplikasi -->
        <div class="flex items-center gap-3 mt-10">
            <img src="{{ asset('images/logo-brmp.jpg') }}" alt="Logo BRMP" class="w-12 h-12 rounded-xl object-cover bg-white border border-white/30 shrink-0">
            <div>
                <div class="text-2xl font-bold tracking-tight leading-none">SIMLAB</div>
                <div class="text-xl text-emerald-100/80 mt-0.5">BRMP Lahan Rawa</div>
            </div>
        </div>

        <!-- Judul & Deskripsi Utama -->
        <div class="my-auto py-8">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-green-900 backdrop-blur text-xs font-bold text-white mb-4">
                Laboratorium Pengujian
            </span>
            <h1 class="text-3xl font-bold leading-tight tracking-tight">
                Kelola Penerimaan<br>Sampel Lebih Rapi
            </h1>
            <p id="stepDescription" class="text-sm text-emerald-50/80 mt-3 max-w-sm leading-relaxed transition-all">
                Catat kedatangan sampel tanah, air, tanaman, dan pupuk lengkap dengan nomor registrasi otomatis serta tanda terima resmi.
            </p>
        </div>

        <!-- 3 Kartu Langkah Interaktif -->
        <div class="grid grid-cols-3 gap-2.5">
            <button type="button" onclick="selectStep(0)" id="step-0"
                    class="step-card text-left p-3.5 rounded-2xl transition-all duration-200 bg-white text-slate-900 shadow-lg">
                <span class="step-num w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold mb-3 bg-[#145a3a] text-white">1</span>
                <div class="text-xs font-semibold leading-snug">Registrasi<br>Sampel</div>
            </button>
            <button type="button" onclick="selectStep(1)" id="step-1"
                    class="step-card text-left p-3.5 rounded-2xl transition-all duration-200 bg-white/12 hover:bg-white/20 text-white border border-white/15 backdrop-blur">
                <span class="step-num w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold mb-3 bg-white/20 text-white">2</span>
                <div class="text-xs font-semibold leading-snug">Verifikasi<br>& Uji Lab</div>
            </button>
            <button type="button" onclick="selectStep(2)" id="step-2"
                    class="step-card text-left p-3.5 rounded-2xl transition-all duration-200 bg-white/12 hover:bg-white/20 text-white border border-white/15 backdrop-blur">
                <span class="step-num w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold mb-3 bg-white/20 text-white">3</span>
                <div class="text-xs font-semibold leading-snug">Laporan &<br>Bukti PDF</div>
            </button>
        </div>
    </div>

    <!-- Panel Form Login Kanan -->
    <div class="lg:col-span-6 flex flex-col justify-center px-6 py-8 sm:px-10 lg:px-12">
        <div class="max-w-sm w-full mx-auto">
            <!-- Logo Versi Mobile -->
            <div class="lg:hidden flex items-center gap-2.5 mb-6">
                <img src="{{ asset('images/logo-brmp.jpg') }}" alt="Logo BRMP" class="w-10 h-10 rounded-xl object-cover bg-white border border-slate-200 shrink-0">
                <div>
                    <div class="text-sm font-bold text-slate-900">SIMLAB BRMP</div>
                    <div class="text-[11px] text-slate-500">Laboratorium Pengujian Lahan Rawa</div>
                </div>
            </div>

            <div class="mb-7">
                <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Selamat Datang</h2>
                <p class="text-sm text-slate-500 mt-1">Masuk dengan akun petugas untuk mengelola sampel laboratorium.</p>
            </div>

            @if($errors->any())
                <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200/80 text-rose-700 px-3.5 py-2.5 text-xs font-medium">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Petugas</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="nama@brmp.test"
                           class="w-full rounded-xl bg-slate-100/90 border border-transparent focus:border-[#145a3a] focus:bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-4 focus:ring-emerald-900/10 transition">
                </div>

                <div>
                    <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Kata Sandi</label>
                    <div class="relative">
                        <input type="password" id="password" name="password" required placeholder="Masukkan kata sandi"
                               class="w-full rounded-xl bg-slate-100/90 border border-transparent focus:border-[#145a3a] focus:bg-white px-4 py-3 pr-11 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-4 focus:ring-emerald-900/10 transition">
                        <button type="button" onclick="togglePassword()" aria-label="Tampilkan kata sandi"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-700 p-1">
                            <svg id="eyeIcon" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                <circle cx="12" cy="12" r="3"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-between pt-0.5">
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600 cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="rounded border-slate-300 text-[#145a3a] focus:ring-[#145a3a]">
                        Ingat sesi login
                    </label>
                    <span class="text-[11px] text-slate-400">BRMP Lahan Rawa</span>
                </div>

                <button type="submit"
                        class="w-full bg-[#145a3a] hover:bg-[#0f462d] active:scale-[0.99] text-white font-semibold py-3 rounded-xl text-sm shadow-sm hover:shadow-md transition-all">
                    Masuk ke Sistem
                </button>
            </form>

            <!-- Tombol Isi Cepat Akun Demo -->
            <div class="mt-7 pt-5 border-t border-slate-100">
                <div class="text-[11px] font-medium text-slate-500 text-center mb-3">Akses Cepat Akun Demo (password: <code class="text-slate-700 font-semibold">password</code>)</div>
                <div class="grid grid-cols-3 gap-2">
                    <button type="button" onclick="fillDemo('admin@brmp.test')"
                            class="px-2.5 py-2 rounded-xl border border-slate-200 hover:border-[#145a3a] hover:bg-emerald-50/50 text-xs font-medium text-slate-700 transition">
                        Admin
                    </button>
                    <button type="button" onclick="fillDemo('petugas@brmp.test')"
                            class="px-2.5 py-2 rounded-xl border border-slate-200 hover:border-[#145a3a] hover:bg-emerald-50/50 text-xs font-medium text-slate-700 transition">
                        Petugas
                    </button>
                    <button type="button" onclick="fillDemo('analis@brmp.test')"
                            class="px-2.5 py-2 rounded-xl border border-slate-200 hover:border-[#145a3a] hover:bg-emerald-50/50 text-xs font-medium text-slate-700 transition">
                        Analis
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Teks deskripsi yang berubah saat user mengklik 3 kartu langkah di panel kiri.
const descriptions = [
    'Catat kedatangan sampel tanah, air, tanaman, dan pupuk lengkap dengan nomor registrasi otomatis serta tanda terima resmi.',
    'Verifikasi kelayakan sampel masuk secara cepat, perbarui status pengujian, dan rekam setiap aktivitas petugas secara transparan.',
    'Cetak bukti penerimaan PDF dengan tanda tangan petugas serta pantau 7 laporan rekap laboratorium siap ekspor PDF & Excel.'
];

// Mengubah tampilan kartu langkah yang aktif (index: 0, 1, atau 2).
function selectStep(index) {
    document.getElementById('stepDescription').textContent = descriptions[index];
    document.querySelectorAll('.step-card').forEach((card, i) => {
        const num = card.querySelector('.step-num');
        if (i === index) {
            card.className = 'step-card text-left p-3.5 rounded-2xl transition-all duration-200 bg-white text-slate-900 shadow-lg';
            num.className = 'step-num w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold mb-3 bg-[#145a3a] text-white';
        } else {
            card.className = 'step-card text-left p-3.5 rounded-2xl transition-all duration-200 bg-white/12 hover:bg-white/20 text-white border border-white/15 backdrop-blur';
            num.className = 'step-num w-6 h-6 rounded-full inline-flex items-center justify-center text-xs font-bold mb-3 bg-white/20 text-white';
        }
    });
}

// Menampilkan atau menyembunyikan isi kolom kata sandi.
function togglePassword() {
    const input = document.getElementById('password');
    input.type = input.type === 'password' ? 'text' : 'password';
}

// Mengisi email & password demo secara otomatis untuk mempermudah testing / presentasi.
function fillDemo(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password';
    document.getElementById('email').focus();
}
</script>
</body>
</html>
