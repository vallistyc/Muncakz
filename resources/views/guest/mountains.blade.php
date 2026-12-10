@extends('layouts.app')
@section('title', 'Daftar Gunung')
@section('content')
<h1 class="text-2xl font-bold text-forest-700 mb-4">Gunung</h1>
<form method="GET" class="flex gap-2 mb-6">
    <x-search-bar placeholder="Cari gunung..." value="{{ request('q') }}" />
</form>
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
    @forelse($mountains as $mountain)
    <a href="{{ route('mountains.show', $mountain) }}"
       class="bg-white rounded-2xl shadow p-5 hover:shadow-md transition">
        <h3 class="font-semibold text-forest-700">{{ $mountain->name }}</h3>
        <p class="text-sm text-gray-500">{{ $mountain->province }}</p>
        <p class="text-sm text-gray-600">{{ number_format($mountain->elevation_masl) }} mdpl</p>
        <p class="text-xs text-gray-400 mt-1">{{ $mountain->trips_count }} trip tersedia</p>
    </a>
    @empty
    <div class="col-span-3"><x-empty-state message="Belum ada gunung terdaftar." /></div>
    @endforelse
</div>
<div class="mt-6">{{ $mountains->links() }}</div>
@endsection
