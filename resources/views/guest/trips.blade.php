@extends('layouts.app')
@section('title', 'Katalog Trip')
@section('content')
<h1 class="text-2xl font-bold text-forest-700 mb-4">Semua Trip</h1>

<form method="GET" class="flex flex-wrap gap-2 mb-6">
    <x-search-bar placeholder="Cari trip..." value="{{ request('q') }}" />
    <select name="mountain_id" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        <option value="">Semua Gunung</option>
        @foreach($mountains as $m)
        <option value="{{ $m->id }}" @selected(request('mountain_id') == $m->id)>{{ $m->name }}</option>
        @endforeach
    </select>
</form>

@if($trips->isEmpty())
    <x-empty-state message="Tidak ada trip yang tersedia saat ini." />
@else
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        @foreach($trips as $trip)
            <x-trip-card :trip="$trip" />
        @endforeach
    </div>
    <div class="mt-6">{{ $trips->links() }}</div>
@endif
@endsection
