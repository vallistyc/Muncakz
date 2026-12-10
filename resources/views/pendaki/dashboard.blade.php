@extends('layouts.app')
@section('title','Dashboard Pendaki')
@section('content')
<div class="mb-7">
    <p class="app-eyebrow mb-1">Ruang pendaki</p>
    <h1 class="app-page-title">Halo, {{ auth()->user()->name }}!</h1>
    <p class="mt-2 text-sm text-gray-500 sm:text-base">Pantau perjalanan dan perlengkapanmu dari sini.</p>
</div>
<div class="mb-7 grid grid-cols-1 gap-4 sm:grid-cols-3">
    <a href="{{ route('pendaki.bookings.index') }}" class="app-card app-card--interactive block p-5">
        <p class="text-sm font-semibold text-gray-500">Booking Aktif</p>
        <p class="mt-2 text-3xl font-extrabold tracking-tight text-forest-800">{{ $bookingAktif }}</p>
        <p class="mt-3 text-sm font-bold text-forest-700">Lihat booking <span aria-hidden="true">→</span></p>
    </a>
    <a href="{{ route('pendaki.rentals.index') }}" class="app-card app-card--interactive block p-5">
        <p class="text-sm font-semibold text-gray-500">Sewa Berjalan</p>
        <p class="mt-2 text-3xl font-extrabold tracking-tight text-forest-800">{{ $sewaBerjalan }}</p>
        <p class="mt-3 text-sm font-bold text-forest-700">Lihat sewa <span aria-hidden="true">→</span></p>
    </a>
    <a href="{{ route('trips.index') }}" class="app-card app-card--interactive block p-5">
        <p class="text-sm font-semibold text-gray-500">Siap berangkat?</p>
        <p class="mt-2 text-xl font-extrabold tracking-tight text-forest-800">Cari Trip</p>
        <p class="mt-3 text-sm font-bold text-summit">Jelajahi pilihan <span aria-hidden="true">→</span></p>
    </a>
</div>
<section class="app-card p-5 sm:p-6">
    <div class="mb-4">
        <p class="app-eyebrow mb-1">Perlu ditindaklanjuti</p>
        <h2 class="app-section-title">Tagihan Menunggu Pembayaran</h2>
    </div>
    @if($tagihan->isEmpty())
        <x-empty-state message="Tidak ada tagihan yang menunggu pembayaran." />
    @else
        <div class="space-y-3">
            @foreach($tagihan as $booking)
                <a href="{{ route('pendaki.bookings.show',$booking) }}" class="flex flex-col gap-1 rounded-xl border border-gray-100 p-4 transition hover:border-forest-100 hover:bg-forest-50/50 sm:flex-row sm:items-center sm:justify-between">
                    <span><span class="font-bold text-forest-800">{{ $booking->code }}</span><span class="text-gray-500"> · {{ $booking->trip->title }}</span></span>
                    <span class="font-extrabold text-summit">Rp {{ number_format($booking->total_price,0,',','.') }}</span>
                </a>
            @endforeach
        </div>
    @endif
</section>
@endsection
