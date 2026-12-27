@extends('layouts.app')

@section('title', 'Profil & Tanda Tangan - SIMLAB BRMP')
@section('header', 'Profil & Tanda Tangan Petugas')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
        @csrf
        @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input type="email" value="{{ $user->email }}" disabled class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-500">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Role</label>
            <input type="text" value="{{ $user->roleLabel() }}" disabled class="w-full rounded-lg border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-slate-500">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Kata Sandi Baru (Opsional)</label>
                <input type="password" name="password" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Gambar Tanda Tangan (untuk Bukti Penerimaan Sampel #10)</label>
            @if($user->signature_image)
                <div class="mb-2 p-2 border border-slate-200 rounded-lg inline-block bg-slate-50">
                    <img src="{{ asset($user->signature_image) }}" alt="Tanda tangan" class="h-16 object-contain">
                </div>
            @endif
            <input type="file" name="signature_image" accept="image/png,image/jpeg" class="block w-full text-sm text-slate-500">
            <p class="text-xs text-slate-400 mt-1">Format PNG/JPG, maksimal 1 MB.</p>
        </div>
        <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-2 rounded-lg text-sm font-medium">Simpan Perubahan</button>
    </form>
</div>
@endsection
