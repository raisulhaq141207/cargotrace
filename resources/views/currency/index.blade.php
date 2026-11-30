@extends('layouts.app')

@section('title', 'International Currency Converter')
@section('header_title', 'Currency Converter')

@section('content')
<div class="mx-auto max-w-6xl space-y-6">
    <header class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[.16em] text-blue-700">Global finance tools</p>
            <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-[#071b3a] sm:text-3xl">International Currency Converter</h1>
            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">Convert between currencies with the latest available reference rates, updated securely through CargoTrace.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 self-start rounded-xl border border-slate-200 bg-white px-3.5 py-2.5 text-[11px] font-bold text-slate-600 transition hover:bg-slate-50 sm:self-auto"><i class="fa-solid fa-arrow-left text-[9px]"></i> Dashboard</a>
    </header>
    @include('currency.partials.converter')
</div>
@endsection
