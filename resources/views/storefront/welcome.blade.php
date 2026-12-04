@extends('layouts.app')

@section('title', 'Sambutan')

@section('content')
    <section class="mx-auto grid max-w-7xl gap-10 px-4 py-16 sm:px-6 md:grid-cols-2 md:items-center">
        <div>
            <p class="text-sm font-bold uppercase tracking-widest text-brand-700">Sambutan</p>
            <h1 class="mt-2 font-serif text-4xl font-bold text-slate-900">Salam hangat dari Bapak Dr. KH. Tafsir, M.Ag. &amp; Ibu Prof. Dr. Eny Winaryati, M.Pd.</h1>
            <div class="mt-7 grid grid-cols-2 gap-4">
                <div class="text-center">
                    @if ($tafsirPhoto)
                        <img src="{{ $tafsirPhoto }}" alt="Foto Bapak Tafsir" class="h-52 w-full rounded-2xl object-cover">
                    @else
                        <div class="flex h-52 items-center justify-center rounded-2xl bg-emerald-100 font-serif text-6xl font-bold text-brand-700" aria-label="Foto Bapak Tafsir belum diunggah">T</div>
                    @endif
                    <p class="mt-2 font-semibold">Dr. KH. Tafsir, M.Ag.</p>
                </div>
                <div class="text-center">
                    @if ($enyPhoto)
                        <img src="{{ $enyPhoto }}" alt="Foto Ibu Eny" class="h-52 w-full rounded-2xl object-cover">
                    @else
                        <div class="flex h-52 items-center justify-center rounded-2xl bg-emerald-100 font-serif text-6xl font-bold text-brand-700" aria-label="Foto Ibu Eny belum diunggah">E</div>
                    @endif
                    <p class="mt-2 font-semibold">Prof. Dr. Eny Winaryati, M.Pd.</p>
                </div>
            </div>
        </div>
        <div class="rounded-3xl border border-emerald-100 bg-white p-7 shadow-sm sm:p-10">
            <p class="text-sm font-bold uppercase tracking-widest text-brand-700">Selamat datang</p>
            <blockquote class="mt-4 font-serif text-xl leading-relaxed text-slate-800">“{{ $welcomeMessage }}”</blockquote>
            <p class="mt-5 font-semibold text-slate-600">Bapak Dr. KH. Tafsir, M.Ag. &amp; Ibu Prof. Dr. Eny Winaryati, M.Pd.</p>
            @if (auth()->user()?->role === 'admin')
                <a href="{{ route('admin.dashboard') }}#sambutan" class="mt-5 inline-block text-sm font-semibold text-brand-700 underline">Kelola foto dan sambutan</a>
            @endif
        </div>
    </section>
@endsection
