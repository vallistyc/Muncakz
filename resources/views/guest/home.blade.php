@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<section class="py-10 text-center">
    <h1 class="text-4xl font-bold text-forest-700 mb-3">Open Trip Mendaki</h1>
    <p class="text-gray-600 mb-6 max-w-xl mx-auto">
        Temukan trip pendakian terbaik, booking dengan mudah, dan sewa perlengkapan lengkap.
    </p>
    <a href="{{ route('trips') }}"
       class="inline-block bg-summit text-white px-6 py-3 rounded-xl font-semibold hover:opacity-90">
        Lihat Semua Trip
    </a>
</section>

@if(isset($trips) && $trips->count())
<section class="mt-8">
    <h2 class="text-xl font-semibold text-forest-700 mb-4">Trip Terdekat</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($trips as $trip)
            <x-trip-card :trip="$trip" />
        @endforeach
    </div>
</section>
@endif
@endsection
