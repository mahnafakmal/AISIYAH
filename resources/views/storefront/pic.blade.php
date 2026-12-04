@extends('layouts.app')

@section('title', 'PIC Karesidenan')

@section('content')
    <section class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
        <p class="text-sm font-bold uppercase tracking-widest text-brand-700">Kontak wilayah</p>
        <h1 class="mt-2 font-serif text-4xl font-bold text-slate-900">PIC Karesidenan</h1>
        <p class="mt-3 max-w-2xl text-slate-600">Hubungi PIC untuk informasi produk, ketersediaan stok, dan layanan di wilayah Anda.</p>
        <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($picUsers as $pic)
                <article class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-semibold uppercase tracking-wide text-brand-700">{{ $pic->region }}</p>
                    <h2 class="mt-2 font-serif text-xl font-bold text-slate-900">{{ $pic->name }}</h2>
                    @if ($pic->phone)
                        <p class="mt-2 text-sm text-slate-600">Telepon: {{ $pic->phone }}</p>
                    @endif
                </article>
            @empty
                <p class="rounded-2xl border border-dashed border-emerald-200 bg-emerald-50 p-6 text-slate-600 sm:col-span-2 lg:col-span-3">Informasi PIC Karesidenan belum tersedia.</p>
            @endforelse
        </div>
    </section>
@endsection
