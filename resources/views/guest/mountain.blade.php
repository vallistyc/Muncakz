@extends('layouts.app')
@section('title', $mountain->name)
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-2xl font-bold text-forest-700 mb-1">{{ $mountain->name }}</h1>
    <p class="text-gray-500 mb-4">{{ $mountain->province }} · {{ number_format($mountain->elevation_masl) }} mdpl</p>
    @if($mountain->description)
    <p class="text-gray-600 mb-6">{{ $mountain->description }}</p>
    @endif
    <h2 class="text-lg font-semibold text-forest-700 mb-3">Trip Tersedia</h2>
    @if($mountain->trips->isEmpty())
        <x-empty-state message="Belum ada trip untuk gunung ini." />
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach($mountain->trips as $trip)
                <x-trip-card :trip="$trip" />
            @endforeach
        </div>
    @endif
</div>
@endsection
