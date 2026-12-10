@extends('layouts.app')
@section('title', $trip->title)
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-forest-700 mb-1">{{ $trip->title }}</h1>
    <p class="text-gray-500 mb-4">{{ $trip->mountain->name }}</p>

    <div class="bg-white rounded-2xl shadow p-6 mb-6 text-sm space-y-2">
        <p><span class="font-medium">Berangkat:</span> {{ $trip->departure_date->format('d M Y') }}</p>
        <p><span class="font-medium">Kembali:</span> {{ $trip->return_date->format('d M Y') }}</p>
        <p><span class="font-medium">Titik Kumpul:</span> {{ $trip->meeting_point }}</p>
        <p><span class="font-medium">Harga:</span> Rp {{ number_format($trip->price, 0, ',', '.') }}/orang</p>
        <p><span class="font-medium">Sisa Kuota:</span> {{ $trip->remainingQuota() }} dari {{ $trip->quota }}</p>
        <p><span class="font-medium">Kesulitan:</span> {{ ucfirst($trip->difficulty) }}</p>
        <p><span class="font-medium">Status:</span> <x-status-badge :status="$trip->status" /></p>
        @if($trip->description)
        <p class="text-gray-600 pt-2">{{ $trip->description }}</p>
        @endif
    </div>

    @auth
        @if(!auth()->user()->hasRole('pengelola') && $trip->status === 'buka')
            <a href="{{ route('pendaki.bookings.create') }}?trip_id={{ $trip->id }}"
               class="inline-block bg-summit text-white px-6 py-3 rounded-xl font-semibold hover:opacity-90">
                Booking Sekarang
            </a>
        @elseif($trip->status === 'penuh')
            <p class="text-amber-600 font-medium">Trip ini sudah penuh.</p>
        @endif
    @else
        @if($trip->status === 'buka')
            <a href="{{ route('login') }}"
               class="inline-block bg-summit text-white px-6 py-3 rounded-xl font-semibold hover:opacity-90">
                Masuk untuk Booking
            </a>
        @endif
    @endauth

    <a href="{{ route('trips') }}" class="mt-4 inline-block text-sm text-gray-500 hover:underline">← Semua Trip</a>
</div>
@endsection
