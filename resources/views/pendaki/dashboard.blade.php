@extends('layouts.app')

@section('title', 'Dashboard Pendaki')

@section('content')
<h1 class="text-2xl font-bold text-forest-700 mb-4">
    Halo, {{ auth()->user()->name }}! 👋
</h1>

<div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
    <a href="{{ route('pendaki.bookings.index') }}"
       class="bg-white rounded-2xl shadow p-6 hover:shadow-md transition">
        <p class="text-sm text-gray-500 mb-1">Booking Saya</p>
        <p class="text-2xl font-bold text-forest-700">Lihat →</p>
    </a>
    <a href="{{ route('pendaki.rentals.index') }}"
       class="bg-white rounded-2xl shadow p-6 hover:shadow-md transition">
        <p class="text-sm text-gray-500 mb-1">Sewa Alat</p>
        <p class="text-2xl font-bold text-forest-700">Lihat →</p>
    </a>
</div>
@endsection
