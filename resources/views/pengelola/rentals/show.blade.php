@extends('layouts.app')
@section('title','Detail Sewa')
@section('content')
<div class="max-w-xl mx-auto space-y-4">
<div class="bg-white rounded-2xl shadow p-6"><div class="flex justify-between items-center mb-3"><h1 class="text-xl font-bold text-forest-700">{{ $rental->code }}</h1><x-status-badge :status="$rental->status" /></div>
<div class="text-sm space-y-1"><p><span class="font-medium">Pendaki:</span> {{ $rental->user->name }}</p><p><span class="font-medium">Periode:</span> {{ $rental->start_date->format('d M Y') }} – {{ $rental->end_date->format('d M Y') }}</p><p><span class="font-medium">Total:</span> Rp {{ number_format($rental->total_price,0,',','.') }}</p></div></div>
@if($rental->gearReturn)
<div class="bg-white rounded-2xl shadow p-6 text-sm space-y-1">
    <h2 class="font-semibold text-forest-700">Pengembalian</h2>
    <p>Diterima {{ $rental->gearReturn->returned_at->format('d M Y') }} · {{ \Illuminate\Support\Str::headline($rental->gearReturn->condition) }}</p>
    <p>Terlambat {{ $rental->gearReturn->late_days }} hari · Denda Rp {{ number_format($rental->gearReturn->fine_amount,0,',','.') }}</p>
    @if($rental->gearReturn->note)<p>{{ $rental->gearReturn->note }}</p>@endif
</div>
@endif
@if($rental->status==='diajukan')
<form method="POST" action="{{ route('pengelola.rentals.update',$rental) }}" class="bg-white rounded-2xl shadow p-6 space-y-3">@csrf @method('PUT')
<input type="text" name="note" placeholder="Catatan" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
<div class="flex gap-2"><button name="decision" value="setuju" class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm">Setujui</button><button name="decision" value="tolak" class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm">Tolak</button></div></form>
@elseif($rental->status==='disetujui')
<a href="{{ route('pengelola.rentals.return.create',$rental) }}" class="inline-block bg-forest-700 text-white px-5 py-2 rounded-lg font-semibold">Catat Pengembalian</a>
@endif
<a href="{{ route('pengelola.rentals.index') }}" class="inline-block text-sm text-gray-500 hover:underline">← Kembali</a></div>
@endsection
