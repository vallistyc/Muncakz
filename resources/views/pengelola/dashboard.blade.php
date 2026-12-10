@extends('layouts.app')
@section('title','Dashboard Pengelola')
@section('content')
<div class="mb-7">
    <p class="app-eyebrow mb-1">Panel operasional</p>
    <h1 class="app-page-title">Dashboard Pengelola</h1>
    <p class="mt-2 text-sm text-gray-500 sm:text-base">Ringkasan aktivitas dan hal yang perlu ditinjau.</p>
</div>
<div class="mb-7 grid grid-cols-1 gap-3 sm:grid-cols-3">
    <a href="{{ route('pengelola.payments.index') }}" class="app-card app-card--interactive flex items-center justify-between gap-3 p-4 sm:p-5">
        <span class="text-sm font-semibold text-gray-600">Pembayaran Menunggu</span><span class="flex h-11 min-w-11 items-center justify-center rounded-xl bg-amber-50 px-3 text-xl font-extrabold text-amber-700">{{ $pembayaranMenunggu }}</span>
    </a>
    <a href="{{ route('pengelola.rentals.index') }}" class="app-card app-card--interactive flex items-center justify-between gap-3 p-4 sm:p-5">
        <span class="text-sm font-semibold text-gray-600">Sewa Diajukan</span><span class="flex h-11 min-w-11 items-center justify-center rounded-xl bg-amber-50 px-3 text-xl font-extrabold text-amber-700">{{ $sewaDiajukan }}</span>
    </a>
    <a href="{{ route('pengelola.cancellations.index') }}" class="app-card app-card--interactive flex items-center justify-between gap-3 p-4 sm:p-5">
        <span class="text-sm font-semibold text-gray-600">Pembatalan Diajukan</span><span class="flex h-11 min-w-11 items-center justify-center rounded-xl bg-amber-50 px-3 text-xl font-extrabold text-amber-700">{{ $pembatalanDiajukan }}</span>
    </a>
</div>
<section class="app-card mb-7 p-5 sm:p-6">
    <div class="mb-4">
        <p class="app-eyebrow mb-1">Jadwal mendatang</p>
        <h2 class="app-section-title">Trip Terdekat</h2>
    </div>
    @if($tripTerdekat->isEmpty())
        <x-empty-state message="Belum ada trip yang akan datang." />
    @else
        <div class="space-y-3">
            @foreach($tripTerdekat as $trip)
                <div class="flex flex-col gap-3 rounded-xl border border-gray-100 p-4 sm:flex-row sm:items-center sm:justify-between">
                    <div><p class="font-bold text-forest-800">{{ $trip->title }}</p><p class="mt-1 text-sm text-gray-500">{{ $trip->mountain->name }} · {{ $trip->departure_date->format('d M Y') }}</p></div>
                    <p class="shrink-0 rounded-lg bg-forest-50 px-3 py-2 text-sm font-bold text-forest-800">{{ $trip->booked_count }} / {{ $trip->quota }} peserta <span class="font-medium text-gray-500">({{ number_format($trip->quota ? $trip->booked_count / $trip->quota * 100 : 0,1,',','.') }}%)</span></p>
                </div>
            @endforeach
        </div>
    @endif
</section>
<div class="mb-4">
    <p class="app-eyebrow mb-1">Kelola layanan</p>
    <h2 class="app-section-title">Akses Cepat</h2>
</div>
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
    <a href="{{ route('pengelola.mountains.index') }}" class="app-card app-card--interactive p-5"><p class="text-sm font-semibold text-gray-500">Destinasi</p><p class="mt-2 text-lg font-extrabold text-forest-800">Gunung <span class="text-summit">→</span></p></a>
    <a href="{{ route('pengelola.trips.index') }}" class="app-card app-card--interactive p-5"><p class="text-sm font-semibold text-gray-500">Jadwal dan kuota</p><p class="mt-2 text-lg font-extrabold text-forest-800">Trip <span class="text-summit">→</span></p></a>
    <a href="{{ route('pengelola.gears.index') }}" class="app-card app-card--interactive p-5"><p class="text-sm font-semibold text-gray-500">Inventaris</p><p class="mt-2 text-lg font-extrabold text-forest-800">Alat <span class="text-summit">→</span></p></a>
    <a href="{{ route('pengelola.bookings.index') }}" class="app-card app-card--interactive p-5"><p class="text-sm font-semibold text-gray-500">Data peserta</p><p class="mt-2 text-lg font-extrabold text-forest-800">Booking <span class="text-summit">→</span></p></a>
    <a href="{{ route('pengelola.payments.index') }}" class="app-card app-card--interactive p-5"><p class="text-sm font-semibold text-gray-500">Periksa pembayaran</p><p class="mt-2 text-lg font-extrabold text-forest-800">Pembayaran <span class="text-summit">→</span></p></a>
    <a href="{{ route('pengelola.rentals.index') }}" class="app-card app-card--interactive p-5"><p class="text-sm font-semibold text-gray-500">Peralatan pendaki</p><p class="mt-2 text-lg font-extrabold text-forest-800">Sewa <span class="text-summit">→</span></p></a>
</div>
@endsection
