@extends('layouts.app')

@section('title', 'Edit Pelanggan - SIMLAB BRMP')
@section('header', 'Edit Data Pelanggan')

@section('content')
<div class="max-w-xl bg-white rounded-xl border border-slate-200 p-6">
    <form action="{{ route('customers.update', $customer) }}" method="POST" class="space-y-4">
        @csrf @method('PUT')
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Nama Pelanggan *</label>
            <input type="text" name="name" value="{{ old('name', $customer->name) }}" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Instansi / Kelompok Tani / Perusahaan</label>
            <input type="text" name="institution" value="{{ old('institution', $customer->institution) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">No. HP</label>
                <input type="text" name="phone" value="{{ old('phone', $customer->phone) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1">Email</label>
                <input type="email" name="email" value="{{ old('email', $customer->email) }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            </div>
        </div>
        <div>
            <label class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
            <textarea name="address" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ old('address', $customer->address) }}</textarea>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="bg-emerald-700 hover:bg-emerald-800 text-white px-5 py-2 rounded-lg text-sm font-medium">Perbarui</button>
            <a href="{{ route('customers.index') }}" class="bg-slate-200 text-slate-700 px-5 py-2 rounded-lg text-sm">Batal</a>
        </div>
    </form>
</div>
@endsection
