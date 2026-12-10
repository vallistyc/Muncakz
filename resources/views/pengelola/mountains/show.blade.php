@extends('layouts.app')
@section('title', $mountain->name)
@section('content')
<div class="max-w-lg mx-auto">
    <div class="flex justify-between items-center mb-4">
        <h1 class="text-xl font-bold text-forest-700">{{ $mountain->name }}</h1>
        <a href="{{ route('pengelola.mountains.edit', $mountain) }}" class="text-summit hover:underline text-sm">Edit</a>
    </div>
    <div class="bg-white rounded-2xl shadow p-6 space-y-2 text-sm">
        <p><span class="font-medium text-gray-500">Provinsi:</span> {{ $mountain->province }}</p>
        <p><span class="font-medium text-gray-500">Kabupaten:</span> {{ $mountain->regency ?? '-' }}</p>
        <p><span class="font-medium text-gray-500">Ketinggian:</span> {{ number_format($mountain->elevation_masl) }} mdpl</p>
        <p><span class="font-medium text-gray-500">Basecamp:</span> {{ $mountain->basecamp ?? '-' }}</p>
        @if($mountain->description)
        <p class="text-gray-600">{{ $mountain->description }}</p>
        @endif
    </div>
    <a href="{{ route('pengelola.mountains.index') }}" class="mt-4 inline-block text-sm text-gray-500 hover:underline">← Kembali</a>
</div>
@endsection
