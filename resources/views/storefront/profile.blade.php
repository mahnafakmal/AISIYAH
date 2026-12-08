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

    <section class="mx-auto max-w-7xl px-4 py-12 sm:px-6">
        <h2 class="font-serif text-3xl font-bold text-slate-900">Pimpinan PT EAHM</h2>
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
    </section>

    <section class="bg-emerald-50/60">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6">
            <h2 class="font-serif text-3xl font-bold text-slate-900">Produk dan Program Unggulan</h2>
            <div class="mt-7 grid gap-6 lg:grid-cols-3">
                <article class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm">
                    <h3 class="font-serif text-2xl font-bold text-slate-900">Biskuit dan Wafer Cahaya</h3>
                    <p class="mt-4 leading-relaxed text-slate-600">Biskuit dan Wafer Cahaya mulai diluncurkan pada awal tahun 2025, diawali dengan produk Biskuit Cahaya Marie Susu untuk menyambut Hari Raya Idulfitri. Seiring perkembangannya, produk ini terus diperluas dengan menghadirkan kemasan satuan serta berbagai varian wafer.</p>
                    <p class="mt-4 leading-relaxed text-slate-600">Distribusi Biskuit dan Wafer Cahaya telah menjangkau berbagai wilayah di Jawa Tengah dan jaringan distribusi berjenjang yang melibatkan komunitas.</p>
                </article>

                <article class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm">
                    <h3 class="font-serif text-2xl font-bold text-slate-900">Natus Skincare</h3>
                    <p class="mt-4 leading-relaxed text-slate-600">Natus merupakan rangkaian produk perawatan kulit halal yang dirancang untuk dapat digunakan oleh laki-laki maupun perempuan.</p>
                    <p class="mt-4 leading-relaxed text-slate-600">Produk Natus mengusung konsep perawatan kulit dasar (basic skincare) yang inklusif, dengan produk awal meliputi:</p>
                    <ul class="mt-4 space-y-3 text-sm leading-relaxed text-slate-600">
                        <li><span class="font-semibold text-slate-800">Moisturizer:</span> Pelembap wajah untuk membantu menjaga kelembapan kulit.</li>
                        <li><span class="font-semibold text-slate-800">Sunscreen:</span> Tabir surya untuk membantu melindungi kulit dari paparan sinar matahari.</li>
                        <li><span class="font-semibold text-slate-800">Facial Wash:</span> Sabun pembersih wajah untuk membantu membersihkan kulit.</li>
                    </ul>
                    <p class="mt-4 leading-relaxed text-slate-600">Natus hadir sebagai pilihan produk perawatan kulit halal yang dapat digunakan oleh berbagai kalangan, baik laki-laki maupun perempuan.</p>
                </article>

                <article class="rounded-3xl border border-emerald-100 bg-white p-6 shadow-sm">
                    <h3 class="font-serif text-2xl font-bold text-slate-900">Resik Cahaya</h3>
                    <p class="mt-4 leading-relaxed text-slate-600">Resik Cahaya merupakan rangkaian produk pembersih rumah tangga yang diformulasikan untuk membantu menjaga kebersihan peralatan makan, pakaian, dan lantai rumah. Hadir dengan pilihan produk yang praktis untuk memenuhi kebutuhan kebersihan sehari-hari.</p>
                    <p class="mt-4 font-semibold text-slate-800">Varian Produk Resik Cahaya:</p>
                    <ul class="mt-3 space-y-3 text-sm leading-relaxed text-slate-600">
                        <li><span class="font-semibold text-slate-800">Cairan Pencuci Piring Ekstrak Jeruk Nipis (600 ml)</span><br>Membantu membersihkan peralatan makan dari kotoran dan sisa minyak dengan aroma segar jeruk nipis.</li>
                        <li><span class="font-semibold text-slate-800">Liquid Detergen (600 ml)</span><br>Cairan deterjen untuk membantu membersihkan pakaian sekaligus memberikan kesegaran dan keharuman.</li>
                        <li><span class="font-semibold text-slate-800">Pembersih Lantai Apple (600 ml)</span><br>Membantu membersihkan lantai serta memberikan aroma apel yang segar pada ruangan.</li>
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
