@extends('layouts.app')
@section('title', 'Detail Sewa')
@section('content')
<div class="max-w-xl mx-auto space-y-4">
    <div class="bg-white rounded-2xl shadow p-6">
        <div class="flex justify-between items-center mb-3">
            <h1 class="text-xl font-bold text-forest-700">{{ $rental->code }}</h1>
            <x-status-badge :status="$rental->status" />
        </div>
        <div class="text-sm space-y-1">
            <p><span class="font-medium">Periode:</span> {{ $rental->start_date->format('d M Y') }} – {{ $rental->end_date->format('d M Y') }} ({{ $rental->days }} hari)</p>
            <p><span class="font-medium">Total:</span> Rp {{ number_format($rental->total_price, 0, ',', '.') }}</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="font-semibold text-forest-700 mb-3">Daftar Alat</h2>
        @foreach($rental->items as $item)
        <div class="text-sm border-b py-2 last:border-0 flex justify-between">
            <span>{{ $item->gear->name }} x{{ $item->qty }}</span>
            <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
        </div>
        @endforeach
    </div>
    <a href="{{ route('pendaki.rentals.index') }}" class="inline-block text-sm text-gray-500 hover:underline">← Kembali</a>
</div>
@endsection
