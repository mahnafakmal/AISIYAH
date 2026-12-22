<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'PT Ekonomi Aisyiyah Hasanah Makmur')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-slate-50 text-slate-800">
    <header class="border-b border-brand-950/80 bg-linear-to-r from-brand-950 via-brand-900 to-brand-950 shadow-[0_8px_24px_rgba(12,36,24,0.12)]">
        <div class="relative mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3 sm:px-6 sm:py-4">
            <a href="{{ route('storefront') }}" class="flex items-center rounded-xl border border-white/70 bg-white px-2 py-1 shadow-sm">
                <img src="{{ asset('images/logo-pt-eahm.png') }}" alt="PT Ekonomi Aisyiyah Hasanah Makmur" class="h-12 w-auto max-w-[min(60vw,320px)] object-contain">
            </a>
            <img src="{{ asset('images/logo-muhammadiyah.png') }}" alt="Muhammadiyah" class="absolute left-1/2 h-10 w-10 -translate-x-1/2 shrink-0 object-contain">
            <button type="button" data-navigation-toggle aria-controls="primary-navigation" aria-expanded="false" aria-label="Buka menu navigasi" class="inline-flex h-11 w-11 items-center justify-center rounded-xl border border-white/30 text-white transition-colors hover:bg-white/10 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white xl:hidden">
                <svg data-menu-icon-open xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <svg data-menu-icon-close xmlns="http://www.w3.org/2000/svg" class="hidden h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m6 6 12 12M18 6 6 18" />
                </svg>
            </button>
            <nav id="primary-navigation" aria-label="Navigasi utama" class="hidden w-full flex-col gap-1 border-t border-white/15 pt-3 text-sm font-medium text-emerald-50 xl:flex xl:w-auto xl:flex-row xl:flex-wrap xl:items-center xl:gap-3 xl:border-0 xl:pt-0">
                <a href="{{ route('storefront.profile') }}" class="rounded-xl px-3 py-2.5 transition-colors hover:bg-white/10 hover:text-white xl:rounded-full xl:px-2">Profil</a>
                <a href="{{ route('storefront.welcome') }}" class="rounded-xl px-3 py-2.5 transition-colors hover:bg-white/10 hover:text-white xl:rounded-full xl:px-2">Sambutan</a>
                <a href="{{ route('storefront.products') }}" class="rounded-xl px-3 py-2.5 transition-colors hover:bg-white/10 hover:text-white xl:rounded-full xl:px-2">Produk</a>
                <a href="{{ route('storefront.pic') }}" class="rounded-xl px-3 py-2.5 transition-colors hover:bg-white/10 hover:text-white xl:rounded-full xl:px-2">PIC Karesidenan</a>
                @auth
                    @if (auth()->user()->role === 'customer')
                        <a href="{{ route('cart.index') }}" class="rounded-xl border border-white/25 px-3 py-2.5 hover:bg-white/10 xl:rounded-full">Keranjang</a>
                        <a href="{{ route('orders.index') }}" class="rounded-xl px-3 py-2.5 hover:bg-white/10 hover:text-emerald-100 xl:rounded-full xl:px-2">Pesanan</a>
                    @elseif (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-3 py-2.5 hover:bg-white/10 hover:text-emerald-100 xl:rounded-full xl:px-2">Dashboard Admin</a>
                    @elseif (auth()->user()->role === 'pic')
                        <a href="{{ route('pic.dashboard') }}" class="rounded-xl px-3 py-2.5 hover:bg-white/10 hover:text-emerald-100 xl:rounded-full xl:px-2">Dashboard PIC</a>
                    @else
                        <a href="{{ route('pimpinan.dashboard') }}" class="rounded-xl px-3 py-2.5 hover:bg-white/10 hover:text-emerald-100 xl:rounded-full xl:px-2">Dashboard Pimpinan</a>
                    @endif
                    <span class="px-3 py-2 text-white/90 xl:px-1">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="px-3 py-1 xl:px-0">
                        @csrf
                        <button class="w-full rounded-full bg-white px-4 py-2.5 text-left font-semibold text-brand-800 hover:bg-emerald-50 xl:w-auto xl:text-center" type="submit">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-full bg-white px-4 py-2.5 text-center font-semibold text-brand-900 transition-colors hover:bg-emerald-100">Masuk</a>
                @endauth
            </nav>
        </div>
    </header>

    @if (session('status'))
        <div class="mx-auto mt-5 max-w-7xl px-4 sm:px-6">
            <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('status') }}</div>
        </div>
    @endif
    @if ($errors->any())
        <div class="mx-auto mt-5 max-w-7xl px-4 sm:px-6">
            <div role="alert" class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold">Mohon periksa kembali:</p>
                <ul class="mt-1 list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-emerald-900 bg-brand-950 text-emerald-50">
        <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 md:grid-cols-2">
            <div>
                <p class="font-serif text-lg font-bold">PT Ekonomi Aisyiyah Hasanah Makmur</p>
                <p class="mt-2 text-sm text-emerald-100/75">Membangun kemandirian ekonomi umat bersama UMKM.</p>
                @if (($marketplaceLinks ?? collect())->isNotEmpty())
                    <div class="mt-5">
                        <h2 class="text-sm font-semibold">Belanja di Marketplace</h2>
                        <div class="mt-2 flex flex-wrap gap-3 text-sm">
                            @foreach ($marketplaceLinks as $marketplaceLink)
                                <a href="{{ $marketplaceLink['url'] }}" target="_blank" rel="noopener noreferrer" class="text-emerald-100 underline decoration-emerald-100/50 underline-offset-4 hover:text-white">{{ $marketplaceLink['name'] }}</a>
                            @endforeach
                        </div>
                    </div>
                @endif
                <p class="mt-5 text-xs text-emerald-100/60">&copy; {{ now()->year }} PT Ekonomi Aisyiyah Hasanah Makmur. Seluruh hak cipta dilindungi.</p>
            </div>
            <div id="pic">
                <h2 class="font-semibold">PIC Karesidenan</h2>
                <div class="mt-3 grid gap-2 text-sm text-emerald-100/80 sm:grid-cols-2">
                    @forelse ($picUsers ?? [] as $pic)
                        @php /** @var \App\Models\User $pic */ @endphp
                        <div>
                            <span class="font-semibold text-white">{{ $pic->region }}</span>
                            <span class="block">{{ $pic->name }}@if ($pic->phone) · {{ $pic->phone }}@endif</span>
                        </div>
                    @empty
                        <p class="text-emerald-100/60">Informasi PIC akan tampil setelah Admin menambahkan akun PIC.</p>
                    @endforelse
                </div>
                <a href="{{ route('storefront.pic') }}" class="mt-3 inline-block text-sm text-emerald-100 underline underline-offset-4">Lihat halaman PIC Karesidenan</a>
            </div>
        </div>
    </footer>
</body>
</html>
