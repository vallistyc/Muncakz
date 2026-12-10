@extends('layouts.app')
@section('title','Katalog Trip')
@section('content')
<div class="mb-6">
    <p class="app-eyebrow mb-1">Temukan petualanganmu</p>
    <h1 class="app-page-title">Jelajahi Trip</h1>
    <p class="mt-2 text-sm text-gray-500 sm:text-base">Pilih perjalanan yang sesuai dengan waktu dan tujuanmu.</p>
</div>
<form method="GET" class="app-card mb-7 flex flex-col gap-3 p-3 sm:flex-row">
    <x-search-bar placeholder="Cari nama trip..." value="{{ request('q') }}" />
    <label class="sr-only" for="mountain-filter">Filter gunung</label>
    <select id="mountain-filter" name="mountain_id" onchange="this.form.submit()" class="w-full border border-gray-300 px-3 py-2 text-sm sm:w-56">
        <option value="">Semua Gunung</option>
        @foreach($mountains as $m)<option value="{{ $m->id }}" @selected(request('mountain_id')==$m->id)>{{ $m->name }}</option>@endforeach
    </select>
</form>
@if($trips->isEmpty())<x-empty-state message="Tidak ada trip yang tersedia." />
@else
<div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
    @foreach($trips as $trip)<x-trip-card :trip="$trip" />@endforeach
</div>
<div class="mt-6">{{ $trips->links() }}</div>
@endif
@endsection
