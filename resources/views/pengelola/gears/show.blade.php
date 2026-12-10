@extends('layouts.app')
@section('title', $gear->name)
@section('content')
<div class="max-w-md mx-auto">
    <h1 class="text-xl font-bold text-forest-700 mb-4">{{ $gear->name }}</h1>
    <div class="bg-white rounded-2xl shadow p-6 space-y-2 text-sm">
        <p><span class="font-medium text-gray-500">Kategori:</span> {{ $gear->category }}</p>
        <p><span class="font-medium text-gray-500">Harga/hari:</span> Rp {{ number_format($gear->price_per_day, 0, ',', '.') }}</p>
        <p><span class="font-medium text-gray-500">Stok:</span> {{ $gear->stock }}</p>
        @if($gear->description) <p class="text-gray-600">{{ $gear->description }}</p> @endif
    </div>
    <a href="{{ route('pengelola.gears.index') }}" class="mt-4 inline-block text-sm text-gray-500 hover:underline">← Kembali</a>
</div>
@endsection
