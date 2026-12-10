@extends('layouts.app')

@section('title', 'Dashboard Pengelola')

@section('content')
<h1 class="text-2xl font-bold text-forest-700 mb-4">
    Dashboard Pengelola
</h1>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <a href="{{ route('pengelola.mountains.index') }}"
       class="bg-white rounded-2xl shadow p-5 hover:shadow-md transition">
        <p class="text-sm text-gray-500">Gunung</p>
        <p class="text-xl font-bold text-forest-700">Kelola →</p>
    </a>
    <a href="{{ route('pengelola.trips.index') }}"
       class="bg-white rounded-2xl shadow p-5 hover:shadow-md transition">
        <p class="text-sm text-gray-500">Trip</p>
        <p class="text-xl font-bold text-forest-700">Kelola →</p>
    </a>
    <a href="{{ route('pengelola.gears.index') }}"
       class="bg-white rounded-2xl shadow p-5 hover:shadow-md transition">
        <p class="text-sm text-gray-500">Alat</p>
        <p class="text-xl font-bold text-forest-700">Kelola →</p>
    </a>
    <a href="{{ route('pengelola.bookings.index') }}"
       class="bg-white rounded-2xl shadow p-5 hover:shadow-md transition">
        <p class="text-sm text-gray-500">Booking</p>
        <p class="text-xl font-bold text-forest-700">Kelola →</p>
    </a>
    <a href="{{ route('pengelola.payments.index') }}"
       class="bg-white rounded-2xl shadow p-5 hover:shadow-md transition">
        <p class="text-sm text-gray-500">Pembayaran</p>
        <p class="text-xl font-bold text-forest-700">Kelola →</p>
    </a>
    <a href="{{ route('pengelola.rentals.index') }}"
       class="bg-white rounded-2xl shadow p-5 hover:shadow-md transition">
        <p class="text-sm text-gray-500">Sewa</p>
        <p class="text-xl font-bold text-forest-700">Kelola →</p>
    </a>
</div>
@endsection
