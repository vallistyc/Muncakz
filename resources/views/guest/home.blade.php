@extends('layouts.app')
@section('title','Beranda')
@section('content')
<section class="relative isolate overflow-hidden rounded-[2rem] bg-gradient-to-br from-forest-800 via-forest-700 to-forest-900 px-6 py-10 text-white shadow-xl shadow-forest-900/15 sm:px-10 sm:py-14 lg:min-h-[390px] lg:px-14">
    <svg class="pointer-events-none absolute inset-0 -z-10 h-full w-full opacity-25" viewBox="0 0 1200 480" preserveAspectRatio="xMidYMax slice" fill="none" aria-hidden="true">
        <circle cx="1000" cy="90" r="145" fill="white" fill-opacity=".08"/>
        <path d="M0 400 255 148l105 105 145-165 335 312H0Z" fill="white" fill-opacity=".11"/>
        <path d="m410 400 250-270 350 370H410Z" fill="white" fill-opacity=".1"/>
        <path d="m703 250 140 150h-280l140-150Z" fill="white" fill-opacity=".12"/>
        <path d="M0 435c180-55 330-30 475 5 155 38 335 35 725-30v70H0v-45Z" fill="#102D22" fill-opacity=".45"/>
    </svg>

    <div class="relative max-w-3xl">
        <h1 class="mt-5 max-w-2xl text-4xl font-extrabold leading-tight tracking-tight sm:text-5xl lg:text-6xl">
            Temukan jalur baru, <span class="text-orange-200">bawa cerita pulang.</span>
        </h1>
        <p class="mt-5 max-w-xl text-base leading-relaxed text-white/80 sm:text-lg">
            Pilih open trip, cek jadwal dan harga dengan jelas, lalu siapkan perjalanan mendakimu dengan lebih mudah.
        </p>
        <div class="mt-8 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('trips.index') }}" class="inline-flex min-h-12 items-center justify-center gap-2 rounded-xl bg-summit px-5 text-sm font-extrabold text-white shadow-lg shadow-black/10 transition hover:bg-orange-700">
                Jelajahi Trip
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                </svg>
            </a>
            <a href="{{ route('mountains.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl border border-white/30 bg-white/10 px-5 text-sm font-bold text-white backdrop-blur transition hover:bg-white/20">
                Lihat Destinasi
            </a>
        </div>
        <div class="mt-8 flex flex-wrap gap-x-6 gap-y-2 text-sm font-medium text-white/75">
            <span class="inline-flex items-center gap-2"><span class="text-orange-200">✓</span> Jadwal yang jelas</span>
            <span class="inline-flex items-center gap-2"><span class="text-orange-200">✓</span> Harga transparan</span>
            <span class="inline-flex items-center gap-2"><span class="text-orange-200">✓</span> Perlengkapan tersedia</span>
        </div>
    </div>
</section>

@if(isset($trips) && $trips->isNotEmpty())
<section class="mt-12">
    <div class="mb-5 flex items-end justify-between gap-4">
        <div>
            <p class="app-eyebrow mb-1">Mulai rencanakan</p>
            <h2 class="app-section-title text-2xl">Trip Terdekat</h2>
        </div>
        <a href="{{ route('trips.index') }}" class="hidden min-h-11 items-center gap-2 rounded-xl px-3 text-sm font-bold text-forest-700 transition hover:bg-forest-50 sm:inline-flex">
            Semua trip <span aria-hidden="true">→</span>
        </a>
    </div>
    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
        @foreach($trips as $trip)<x-trip-card :trip="$trip" />@endforeach
    </div>
    <a href="{{ route('trips.index') }}" class="mt-5 inline-flex min-h-11 w-full items-center justify-center gap-2 rounded-xl border border-forest-100 bg-white text-sm font-bold text-forest-700 sm:hidden">
        Lihat semua trip <span aria-hidden="true">→</span>
    </a>
</section>
@endif
@endsection
