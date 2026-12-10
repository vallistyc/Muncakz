@extends('layouts.app')
@section('title','Catat Pengembalian')
@section('content')
<div class="max-w-xl mx-auto space-y-4">
    <div class="bg-white rounded-2xl shadow p-6">
        <h1 class="text-xl font-bold text-forest-700 mb-2">Pengembalian {{ $rental->code }}</h1>
        <p class="text-sm text-gray-600">{{ $rental->user->name }} · Jatuh tempo {{ $rental->end_date->format('d M Y') }}</p>
        @error('returned_at')<p class="mt-3 text-sm text-red-600">{{ $message }}</p>@enderror
    </div>
    <form method="POST" action="{{ route('pengelola.rentals.return.store',$rental) }}" class="bg-white rounded-2xl shadow p-6 space-y-4">
        @csrf
        <x-form.input name="returned_at" label="Tanggal Dikembalikan" type="date" value="{{ old('returned_at',today()->toDateString()) }}" required />
        <div>
            <label for="condition" class="block text-sm font-medium text-gray-700 mb-1">Kondisi Alat</label>
            <select id="condition" name="condition" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" required>
                @foreach(['baik','rusak_ringan','rusak_berat'] as $condition)
                    <option value="{{ $condition }}" @selected(old('condition')===$condition)>{{ \Illuminate\Support\Str::headline($condition) }}</option>
                @endforeach
            </select>
            @error('condition')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
        </div>
        <x-form.input name="damage_fee" label="Biaya Kerusakan (Rp)" type="number" value="{{ old('damage_fee',0) }}" min="0" />
        <x-form.input name="note" label="Catatan (opsional)" value="{{ old('note') }}" />
        <button type="submit" class="w-full bg-forest-700 text-white px-5 py-3 rounded-lg font-semibold">Simpan Pengembalian</button>
    </form>
</div>
@endsection
