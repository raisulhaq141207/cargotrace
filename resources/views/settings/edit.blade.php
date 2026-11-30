@extends('layouts.app')

@section('title', 'Account Settings')
@section('header_title', 'Settings')

@section('content')
<div class="mx-auto max-w-3xl space-y-5">
    <div>
        <p class="text-[10px] font-bold uppercase tracking-[.16em] text-sky-700">Profile &amp; preferences</p>
        <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#172f50]">Account Settings</h1>
        <p class="mt-1 text-xs text-slate-500">Kelola informasi profil yang digunakan di CargoTrace.</p>
    </div>

    <form method="POST" action="{{ route('settings.update') }}" class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-7">
        @csrf
        @method('PATCH')
        <div class="grid gap-5 sm:grid-cols-2">
            <label class="block">
                <span class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Nama</span>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" required maxlength="255" autocomplete="name" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs text-slate-800 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-50">
                @error('name')<span class="mt-1 block text-[10px] text-rose-600">{{ $message }}</span>@enderror
            </label>
            <label class="block">
                <span class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Email</span>
                <input type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required maxlength="255" autocomplete="email" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs text-slate-800 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-50">
                @error('email')<span class="mt-1 block text-[10px] text-rose-600">{{ $message }}</span>@enderror
            </label>
            <label class="block">
                <span class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Nomor telepon</span>
                <input type="tel" name="phone" value="{{ old('phone', auth()->user()->phone) }}" maxlength="30" autocomplete="tel" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs text-slate-800 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-50">
                @error('phone')<span class="mt-1 block text-[10px] text-rose-600">{{ $message }}</span>@enderror
            </label>
            <label class="block">
                <span class="mb-1.5 block text-[10px] font-bold uppercase tracking-wider text-slate-500">Perusahaan</span>
                <input type="text" name="company" value="{{ old('company', auth()->user()->company) }}" maxlength="255" autocomplete="organization" class="w-full rounded-lg border border-slate-200 px-3 py-2.5 text-xs text-slate-800 outline-none transition focus:border-sky-400 focus:ring-4 focus:ring-sky-50">
                @error('company')<span class="mt-1 block text-[10px] text-rose-600">{{ $message }}</span>@enderror
            </label>
        </div>
        <div class="mt-6 flex justify-end border-t border-slate-100 pt-5">
            <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-[#1769db] px-4 py-2.5 text-[10px] font-bold text-white shadow-sm transition hover:bg-blue-700"><i class="fa-solid fa-check"></i> Simpan perubahan</button>
        </div>
    </form>
</div>
@endsection
