@extends('layouts.app')

@section('title', 'Katalog Produk')

@section('content')
    @if ($promoBanner['enabled'] && filled($promoBanner['badgeTitle']) && filled($promoBanner['offerText']))
        <aside class="border-b border-amber-200 bg-amber-50">
            <div class="mx-auto flex max-w-7xl flex-col gap-2 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between">
                <div>
                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold uppercase tracking-wide text-emerald-800">{{ $promoBanner['badgeTitle'] }}</span>
                    <p class="mt-2 font-semibold text-slate-900">{{ $promoBanner['offerText'] }}</p>
                </div>
                <div class="flex flex-wrap items-center gap-3 text-sm">
                    @if (filled($promoBanner['voucherCode']))
                        <span class="rounded-lg border border-amber-300 bg-white px-3 py-2 font-bold text-amber-900">Kode voucher: {{ $promoBanner['voucherCode'] }}</span>
                    @endif
                    @if (filled($promoBanner['validUntil']))
                        <span class="text-slate-600">{{ $promoBanner['validUntil'] }}</span>
                    @endif
                </div>
            </div>
        </aside>
    @endif

    <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 sm:py-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-brand-700">Katalog</p>
                <h1 class="mt-2 font-serif text-3xl font-bold text-slate-900 sm:text-4xl">Produk pilihan</h1>
                <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600 sm:text-base">Temukan produk pilihan dan belanja dengan nyaman.</p>
            </div>
            @auth
                @if (auth()->user()->role === 'customer')
                    <a href="{{ route('cart.index') }}" class="rounded-full bg-brand-700 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-800">Keranjang ({{ array_sum(session('cart', [])) }})</a>
                @endif
            @else
                <a href="{{ route('login') }}" class="rounded-full border border-brand-700 px-5 py-3 text-sm font-semibold text-brand-800 hover:bg-brand-50">Masuk untuk berbelanja</a>
            @endauth
        </div>

        <nav aria-label="Kategori produk" class="mt-6 flex flex-wrap gap-2">
            @foreach ($categories as $category => $label)
                <a href="#{{ $category }}" class="rounded-full border border-slate-200 bg-white px-4 py-2 text-sm font-medium text-slate-600 transition hover:border-emerald-300 hover:text-brand-800">{{ $label }}</a>
            @endforeach
        </nav>

        <div class="mt-9 space-y-10">
            @foreach ($categories as $category => $label)
                <section id="{{ $category }}" aria-label="{{ $label }}" class="scroll-mt-8">
                    <div class="flex flex-wrap items-end justify-between gap-3 border-b border-slate-200 pb-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-widest text-brand-700">Pilihan </p>
                            <h2 class="mt-1 font-serif text-2xl font-semibold text-slate-900">{{ $label }}</h2>
                        </div>
                        <span class="text-sm text-slate-500">{{ $productsByCategory->get($category, collect())->count() }} produk</span>
                    </div>
                    @if (! empty($productGalleries[$category]['items'] ?? []))
                        <div class="mt-5">
                            <div class="mb-3 flex flex-wrap items-end justify-between gap-2">
                                <h3 class="font-semibold text-slate-800">{{ $productGalleries[$category]['title'] ?? $label }}</h3>
                                <span class="text-xs text-slate-500">Koleksi produk</span>
                            </div>
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                                @foreach ($productGalleries[$category]['items'] as $galleryItem)
                                    <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white transition hover:border-emerald-200 hover:shadow-md">
                                        <div class="aspect-[3/2] overflow-hidden bg-slate-100">
                                            <img src="{{ asset($galleryItem['image']) }}" alt="{{ $galleryItem['name'] }}" loading="lazy" decoding="async" class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.02]">
                                        </div>
                                        <div class="flex min-h-[280px] flex-col p-5 sm:p-6">
                                            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 sm:text-xs">{{ $productGalleries[$category]['brand'] ?? $label }}</p>
                                            <h4 class="mt-1 min-h-10 line-clamp-2 text-sm font-semibold leading-5 text-slate-800">{{ $galleryItem['name'] }}</h4>
                                            <p class="mt-7 min-h-9 text-xs leading-5 text-slate-500">{{ $galleryItem['description'] }}</p>
                                            <p class="mt-auto border-t border-slate-100 pt-4 text-xs font-medium text-slate-500">Harga belum tersedia</p>
                                        </div>
                                    </article>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    <div class="mt-5 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @forelse ($productsByCategory->get($category, collect()) as $product)
                            <article class="group overflow-hidden rounded-xl border border-slate-200 bg-white transition hover:-translate-y-0.5 hover:border-orange-200 hover:shadow-lg">
                                <div class="relative aspect-[3/2] overflow-hidden bg-slate-100">
                                    @if ($product->image_path)
                                        <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($product->image_path) }}" alt="{{ $product->name }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                                    @else
                                        <div class="flex h-full flex-col items-center justify-center gap-2 bg-gradient-to-br from-emerald-50 via-white to-orange-50 px-3 text-center">
                                            <span class="font-serif text-2xl font-bold text-brand-800">{{ $label }}</span>
                                            <span class="text-xs text-slate-500">Foto produk belum tersedia</span>
                                        </div>
                                    @endif
                                    @if ($product->isPromoActive())
                                        <span class="absolute left-2 top-2 rounded-sm bg-[#ee4d2d] px-2 py-1 text-[10px] font-bold text-white sm:text-xs">PROMO -{{ $product->activeDiscountPercent() }}%</span>
                                    @endif
                                </div>
                                <div class="flex min-h-[280px] flex-col p-5 sm:p-6">
                                    <p class="text-[10px] font-bold uppercase tracking-wide text-slate-400 sm:text-xs">{{ $label }}</p>
                                    <h3 class="mt-1 min-h-10 line-clamp-2 text-sm font-medium leading-5 text-slate-800">{{ $product->name }}</h3>
                                    <p class="mt-5 line-clamp-2 min-h-9 text-xs leading-4 text-slate-500">{{ $product->description }}</p>
                                    @if ($product->isPromoActive())
                                        <div class="mt-auto flex min-h-12 flex-col justify-end border-t border-slate-100 pt-3">
                                            <p class="text-base font-bold text-[#ee4d2d] sm:text-lg">Rp {{ number_format($product->currentPrice(), 0, ',', '.') }}</p>
                                            <p class="text-xs text-slate-400 line-through">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                        </div>
                                    @else
                                        <p class="mt-auto flex min-h-12 items-center border-t border-slate-100 pt-3 text-base font-bold text-[#ee4d2d] sm:text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    @endif
                                    <p class="mt-2 border-t border-slate-100 pt-2 text-[10px] text-slate-500 sm:text-xs">Stok {{ number_format($product->inventories_sum_quantity ?? 0, 0, ',', '.') }} unit · UMKM lokal</p>
                                    @auth
                                        @if (auth()->user()->role === 'customer')
                                            <form method="POST" action="{{ route('cart.items.store') }}" class="mt-3 flex flex-col gap-2">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <label class="sr-only" for="qty-{{ $product->id }}">Jumlah {{ $product->name }}</label>
                                                <input id="qty-{{ $product->id }}" type="number" name="quantity" value="1" min="1" max="99" class="w-full rounded-md border border-slate-300 px-3 py-2 text-sm">
                                                <button type="submit" class="w-full rounded-md bg-[#ee4d2d] px-3 py-2 text-xs font-semibold text-white transition hover:bg-[#d73211] sm:text-sm">Tambah ke keranjang</button>
                                            </form>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="mt-3 inline-flex w-full justify-center rounded-md border border-[#ee4d2d] px-3 py-2 text-xs font-semibold text-[#ee4d2d] transition hover:bg-orange-50 sm:text-sm">Masuk untuk memesan</a>
                                    @endauth
                                </div>
                            </article>
                        @empty
                            @if (empty($productGalleries[$category]['items'] ?? []))
                                <p class="rounded-xl border border-dashed border-slate-300 bg-white p-6 text-sm text-slate-500 sm:col-span-3 lg:col-span-4">
                                    Produk kategori {{ $label }} belum tersedia. Hubungi Admin untuk menambahkan produk beserta foto produknya.
                                </p>
                            @endif
                        @endforelse
                    </div>
                </section>
            @endforeach
        </div>
    </section>
@endsection
