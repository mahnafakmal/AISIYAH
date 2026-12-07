@extends('layouts.app')

@section('title', 'PT Ekonomi Aisyiyah Hasanah Makmur')

@section('content')
    <section class="min-h-[500px] bg-gradient-to-br from-brand-950 via-brand-900 to-brand-800 text-white">
        <div class="mx-auto grid min-h-[500px] max-w-7xl gap-10 px-4 py-12 sm:px-6 md:grid-cols-2 md:items-center md:py-16">
            <div>
                <p class="text-sm font-bold uppercase tracking-[0.2em] text-emerald-200">Pemberdayaan ekonomi umat </p>
                <h1 class="mt-5 font-serif text-4xl font-bold leading-[1.08] sm:text-5xl">Produk pilihan, karya<br>usaha lokal.</h1>
                <p class="mt-6 max-w-xl leading-relaxed text-emerald-50/90">Temukan produk skincare, makanan, dan kebersihan dari mitra usaha yang dikurasi oleh PT Ekonomi Aisyiyah Hasanah Makmur.</p>
                <a href="{{ route('storefront.products') }}" class="mt-8 inline-flex rounded-full bg-white px-6 py-3 font-semibold text-brand-900 hover:bg-emerald-50">Lihat kategori produk</a>
            </div>
            <div class="rounded-3xl border border-white/15 bg-white/10 px-8 py-10 shadow-xl backdrop-blur md:px-10 md:py-12">
                <p class="text-sm font-semibold text-emerald-200">Tumbuh bersama</p>
                <h2 class="mt-3 font-serif text-3xl font-bold">Ekonomi yang berdaya dan berkemajuan</h2>
                <p class="mt-4 leading-relaxed text-emerald-50/80">Kami menghubungkan pelanggan dengan produk mitra, sekaligus mendukung pengelolaan persediaan dan penjualan yang lebih tertata.</p>
            </div>
        </div>
    </section>
@endsection
