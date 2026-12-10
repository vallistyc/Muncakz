@extends('layouts.app')
@section('title',$trip->title)
@section('content')
<div class="max-w-2xl mx-auto">
<a href="{{ route('trips.index') }}" class="mb-5 inline-flex min-h-10 items-center gap-2 text-sm font-semibold text-gray-500 transition hover:text-forest-700">
    <span aria-hidden="true">←</span> Kembali ke trip
</a>
<div class="app-card overflow-hidden">
    <div class="h-2 bg-gradient-to-r from-summit via-orange-400 to-amber-300"></div>
    <div class="p-5 sm:p-8">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <p class="app-eyebrow mb-2">{{ $trip->mountain->name }}</p>
                <h1 class="app-page-title">{{ $trip->title }}</h1>
            </div>
            <x-status-badge :status="$trip->status" />
        </div>
        <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div class="rounded-xl bg-forest-50/80 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Tanggal berangkat</p>
                <p class="mt-1 font-bold text-forest-800">{{ $trip->departure_date->format('d M Y') }}</p>
            </div>
            <div class="rounded-xl bg-forest-50/80 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Tanggal kembali</p>
                <p class="mt-1 font-bold text-forest-800">{{ $trip->return_date->format('d M Y') }}</p>
            </div>
            <div class="rounded-xl bg-forest-50/80 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Titik kumpul</p>
                <p class="mt-1 font-bold text-forest-800">{{ $trip->meeting_point }}</p>
            </div>
            <div class="rounded-xl bg-forest-50/80 p-4">
                <p class="text-xs font-semibold uppercase tracking-wide text-gray-500">Kesulitan</p>
                <p class="mt-1 font-bold text-forest-800">{{ ucfirst($trip->difficulty) }}</p>
            </div>
        </div>
        @if($trip->description)
            <p class="mt-5 leading-relaxed text-gray-600">{{ $trip->description }}</p>
        @endif
        <div class="mt-6 flex flex-col gap-4 border-t border-gray-100 pt-5 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-gray-500">Harga per orang</p>
                <p class="text-2xl font-extrabold tracking-tight text-forest-800">Rp {{ number_format($trip->price,0,',','.') }}</p>
                <p class="mt-1 text-sm text-gray-500">Sisa {{ $trip->remainingQuota() }} dari {{ $trip->quota }} kursi</p>
            </div>
            @auth
                @if(!auth()->user()->hasRole('pengelola')&&$trip->status==='buka')
                    <a href="{{ route('pendaki.bookings.create', ['trip' => $trip->id]) }}" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-summit px-6 text-sm font-extrabold text-white shadow-sm transition hover:bg-orange-700">Booking Sekarang</a>
                @elseif($trip->status==='penuh')
                    <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm font-semibold text-amber-800">Trip ini sudah penuh.</p>
                @endif
            @else
                @if($trip->status==='buka')
                    <a href="{{ route('login') }}" class="inline-flex min-h-12 items-center justify-center rounded-xl bg-summit px-6 text-sm font-extrabold text-white shadow-sm transition hover:bg-orange-700">Masuk untuk Booking</a>
                @endif
            @endauth
        </div>
    </div>
</div>
</div>
@endsection
