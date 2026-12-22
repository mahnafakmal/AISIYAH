@extends('layouts.app')

@section('title', 'Profil Perusahaan')

@section('content')
    <section class="bg-emerald-50/70">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-20">
            <p class="text-sm font-bold uppercase tracking-widest text-brand-700">Profil perusahaan</p>
            <h1 class="mt-2 font-serif text-4xl font-bold text-slate-900">Berkarya dan berdaya bersama</h1>
            <p class="mt-6 max-w-3xl text-lg leading-relaxed text-slate-700">PT Ekonomi Aisyiyah Hasanah Makmur (PT EAHM) merupakan badan usaha yang berada di bawah naungan Pimpinan Wilayah Aisyiyah (PWA) Jawa Tengah yang berlokasi di Semarang. PT EAHM berfokus pada pengembangan kemandirian ekonomi dan peningkatan kesejahteraan sosial di lingkungan Muhammadiyah dan 'Aisyiyah.</p>
        </div>
    </section>

    <section class="relative isolate overflow-hidden bg-white">
        <img src="{{ asset('images/logo-muhammadiyah.png') }}" alt="" aria-hidden="true" class="pointer-events-none absolute left-1/2 top-1/2 h-80 w-80 -translate-x-1/2 -translate-y-1/2 object-contain opacity-20 sm:h-[30rem] sm:w-[30rem]">
        <div class="relative z-10 mx-auto max-w-7xl px-4 py-12 sm:px-6">
            <h2 class="font-serif text-3xl font-bold text-slate-900">Pimpinan PT Ekonomi Aisyiyah Hasanah Makmur</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-2">
                <article class="rounded-3xl border border-emerald-100 bg-white p-5 text-center shadow-sm">
                    <img src="{{ $tafsirPhoto }}" alt="Foto Bapak Tafsir" class="h-80 w-full rounded-2xl bg-slate-50 object-contain">
                    <h3 class="mt-4 font-semibold text-slate-900">Dr. KH. Tafsir, M.Ag.</h3>
                </article>
                <article class="rounded-3xl border border-emerald-100 bg-white p-5 text-center shadow-sm">
                    <img src="{{ $enyPhoto }}" alt="Foto Ibu Eny" class="h-80 w-full rounded-2xl bg-slate-50 object-contain">
                    <h3 class="mt-4 font-semibold text-slate-900">Prof. Dr. Eny Winaryati, M.Pd.</h3>
                </article>
            </div>
        </div>
    </section>

    <section class="bg-emerald-50/60">
        <div class="mx-auto max-w-7xl px-4 py-12 sm:px-6 sm:py-16">
            <div>
                <p class="text-sm font-bold uppercase tracking-widest text-brand-700">Pilihan UMKM</p>
                <h2 class="mt-2 font-serif text-3xl font-bold text-slate-900">Produk dan Program Unggulan</h2>
            </div>
            <div class="mt-6 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                <article class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
                    <span class="inline-flex rounded-full bg-amber-100 px-3 py-1 text-xs font-bold text-amber-900">Makanan</span>
                    <h3 class="mt-4 font-serif text-xl font-bold text-slate-900">Biskuit dan Wafer Cahaya</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">Diluncurkan pada awal 2025, diawali dengan Biskuit Cahaya Marie Susu untuk menyambut Hari Raya Idulfitri.</p>
                    <p class="mt-3 text-sm leading-6 text-slate-600">Kini tersedia dalam kemasan satuan dan beragam varian wafer untuk jaringan distribusi di Jawa Tengah.</p>
                </article>

                <article class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm">
                    <span class="inline-flex rounded-full bg-sky-100 px-3 py-1 text-xs font-bold text-sky-900">Perawatan kulit</span>
                    <h3 class="mt-4 font-serif text-xl font-bold text-slate-900">Natus Skincare</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">Rangkaian perawatan kulit halal untuk laki-laki maupun perempuan.</p>
                    <div class="mt-4 grid gap-2 text-sm">
                        <p class="rounded-xl bg-slate-50 px-3 py-2.5"><span class="font-semibold text-slate-800">Moisturizer</span><span class="block text-xs leading-5 text-slate-500">Melembapkan dan menjaga kelembapan kulit.</span></p>
                        <p class="rounded-xl bg-slate-50 px-3 py-2.5"><span class="font-semibold text-slate-800">Sunscreen</span><span class="block text-xs leading-5 text-slate-500">Melindungi kulit dari paparan sinar matahari.</span></p>
                        <p class="rounded-xl bg-slate-50 px-3 py-2.5"><span class="font-semibold text-slate-800">Facial Wash</span><span class="block text-xs leading-5 text-slate-500">Membersihkan wajah secara lembut.</span></p>
                    </div>
                </article>

                <article class="rounded-2xl border border-emerald-100 bg-white p-5 shadow-sm md:col-span-2 lg:col-span-1">
                    <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-900">Rumah tangga</span>
                    <h3 class="mt-4 font-serif text-xl font-bold text-slate-900">Resik Cahaya</h3>
                    <p class="mt-3 text-sm leading-6 text-slate-600">Produk pembersih rumah tangga praktis untuk menjaga kebersihan peralatan makan, pakaian, dan lantai.</p>
                    <ul class="mt-4 space-y-2 text-sm text-slate-600">
                        <li class="flex gap-3 rounded-xl bg-slate-50 px-3 py-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-700"></span><span><span class="font-semibold text-slate-800">Cairan Pencuci Piring</span> · Ekstrak jeruk nipis, 600 ml</span></li>
                        <li class="flex gap-3 rounded-xl bg-slate-50 px-3 py-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-700"></span><span><span class="font-semibold text-slate-800">Liquid Detergen</span> · Segar dan harum, 600 ml</span></li>
                        <li class="flex gap-3 rounded-xl bg-slate-50 px-3 py-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-700"></span><span><span class="font-semibold text-slate-800">Pembersih Lantai</span> · Aroma apel, 600 ml</span></li>
                    </ul>
                </article>
            </div>
        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-5 px-4 py-12 sm:px-6 md:grid-cols-3">
        <article class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
            <h2 class="font-serif text-xl font-bold">Mendukung Mitratolo</h2>
            <p class="mt-3 leading-relaxed text-slate-600">Membantu produk usaha lokal menjangkau pelanggan melalui katalog yang mudah diakses.</p>
        </article>
        <article class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
            <h2 class="font-serif text-xl font-bold">Produk pilihan</h2>
            <p class="mt-3 leading-relaxed text-slate-600">Menyediakan produk skincare, makanan, dan kebersihan dari mitra usaha.</p>
        </article>
        <article class="rounded-2xl border border-emerald-100 bg-white p-6 shadow-sm">
            <h2 class="font-serif text-xl font-bold">Pengelolaan wilayah</h2>
            <p class="mt-3 leading-relaxed text-slate-600">Mendukung pencatatan stok dan penjualan melalui PIC Karesidenan.</p>
        </article>
    </section>

    <section class="mx-auto max-w-7xl px-4 pb-16 sm:px-6">
        <div class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm sm:p-8">
            <p class="text-sm font-bold uppercase tracking-widest text-brand-700">Lokasi</p>
            <h2 class="mt-2 font-serif text-2xl font-bold text-slate-900">Alamat kantor</h2>
            <address class="mt-4 max-w-2xl not-italic leading-relaxed text-slate-700">{{ $companyAddress }}</address>
            <a href="https://www.google.com/maps/search/?api=1&amp;query={{ rawurlencode($companyAddress) }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex rounded-full bg-brand-700 px-5 py-3 text-sm font-semibold text-white hover:bg-brand-800">Lihat di Google Maps</a>
            <div class="mt-8 border-t border-emerald-100 pt-6">
                <p class="text-sm font-bold uppercase tracking-widest text-brand-700">Kontak email</p>
                <a href="mailto:eahm.official@gmail.com" class="mt-2 inline-block font-semibold text-brand-800 underline underline-offset-4 hover:text-brand-700">eahm.official@gmail.com</a>
            </div>
        </div>
    </section>
@endsection
