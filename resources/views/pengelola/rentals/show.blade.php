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
            <p><span class="font-medium">Pendaki:</span> {{ $rental->user->name }}</p>
            <p><span class="font-medium">Periode:</span> {{ $rental->start_date->format('d M Y') }} – {{ $rental->end_date->format('d M Y') }}</p>
            <p><span class="font-medium">Total:</span> Rp {{ number_format($rental->total_price, 0, ',', '.') }}</p>
        </div>
    </div>

    @if($rental->status === 'diajukan')
    <form method="POST" action="{{ route('pengelola.rentals.update', $rental) }}" class="bg-white rounded-2xl shadow p-6 space-y-3">
        @csrf @method('PUT')
        <input type="text" name="note" placeholder="Catatan (opsional)"
               class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
        <div class="flex gap-2">
            <button name="action" value="setujui" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm hover:opacity-90">Setujui</button>
            <button name="action" value="tolak" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm hover:opacity-90">Tolak</button>
        </div>
    </form>
    @elseif($rental->status === 'disetujui')
    <form method="POST" action="{{ route('pengelola.rentals.update', $rental) }}" class="bg-white rounded-2xl shadow p-6 space-y-3">
        @csrf @method('PUT')
        <input type="hidden" name="action" value="catat_kembali">
        <x-form.input name="returned_at" label="Tanggal Dikembalikan" type="date" required />
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kondisi</label>
            <select name="condition" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                @foreach(['baik','rusak_ringan','rusak_berat'] as $c)
                <option value="{{ $c }}">{{ \Illuminate\Support\Str::headline($c) }}</option>
                @endforeach
            </select>
        </div>
        <x-form.input name="late_days" label="Hari Keterlambatan" type="number" value="0" />
        <x-form.input name="late_fee" label="Denda Keterlambatan (Rp)" type="number" value="0" />
        <x-form.input name="damage_fee" label="Biaya Kerusakan (Rp)" type="number" value="0" />
        <x-form.input name="note" label="Catatan" />
        <button type="submit" class="bg-forest-700 text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90">Catat Pengembalian</button>
    </form>
    @endif
    <a href="{{ route('pengelola.rentals.index') }}" class="inline-block text-sm text-gray-500 hover:underline">← Kembali</a>
</div>
@endsection
