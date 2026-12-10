@extends('layouts.app')
@section('title', 'Sewa Alat')
@section('content')
<div class="max-w-xl mx-auto">
    <h1 class="text-xl font-bold text-forest-700 mb-4">Sewa Alat</h1>
    <form method="POST" action="{{ route('pendaki.rentals.store') }}"
          class="space-y-4">
        @csrf
        <div class="bg-white rounded-2xl shadow p-6 space-y-4">
            <x-form.input name="start_date" label="Tanggal Mulai" type="date" required />
            <x-form.input name="end_date" label="Tanggal Selesai" type="date" required />
        </div>
        <div class="bg-white rounded-2xl shadow p-6">
            <h2 class="font-semibold text-forest-700 mb-3">Pilih Alat</h2>
            <div class="space-y-3">
                @foreach($gears->groupBy('category') as $cat => $items)
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-2">{{ $cat }}</h3>
                @foreach($items as $i => $gear)
                <div class="flex items-center gap-4 text-sm">
                    <input type="hidden" name="items[{{ $loop->parent->index * 100 + $i }}][gear_id]" value="{{ $gear->id }}">
                    <span class="flex-1">{{ $gear->name }}</span>
                    <span class="text-gray-500">Rp {{ number_format($gear->price_per_day, 0, ',', '.') }}/hari</span>
                    <span class="text-gray-400">Stok: {{ $gear->stock }}</span>
                    <input type="number" name="items[{{ $loop->parent->index * 100 + $i }}][qty]"
                           min="0" max="{{ $gear->stock }}" value="0"
                           class="w-16 border border-gray-300 rounded-lg px-2 py-1 text-center text-sm">
                </div>
                @endforeach
                @endforeach
            </div>
        </div>
        <button type="submit" class="w-full bg-forest-700 text-white py-3 rounded-xl font-bold hover:opacity-90">
            Ajukan Sewa
        </button>
    </form>
</div>
@endsection
