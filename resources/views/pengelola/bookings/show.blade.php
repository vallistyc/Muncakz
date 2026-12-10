@extends('layouts.app')
@section('title','Detail Booking')
@section('content')
<div class="max-w-2xl mx-auto space-y-4">
<div class="bg-white rounded-2xl shadow p-6"><div class="flex justify-between items-center mb-3"><h1 class="text-xl font-bold text-forest-700">{{ $booking->code }}</h1><x-status-badge :status="$booking->status" /></div>
<div class="text-sm space-y-1"><p><span class="font-medium">Pendaki:</span> {{ $booking->user->name }}</p><p><span class="font-medium">Trip:</span> {{ $booking->trip->title }}</p><p><span class="font-medium">Total:</span> Rp {{ number_format($booking->total_price,0,',','.') }}</p></div></div>
<div class="bg-white rounded-2xl shadow p-6"><h2 class="font-semibold text-forest-700 mb-3">Peserta</h2>
@foreach($booking->participants as $p)<div class="text-sm border-b py-2 last:border-0"><p class="font-medium">{{ $p->name }}</p><p class="text-gray-500">{{ $p->phone }}</p></div>@endforeach</div>
@if($booking->payments->count())<div class="bg-white rounded-2xl shadow p-6"><h2 class="font-semibold text-forest-700 mb-3">Pembayaran</h2>
@foreach($booking->payments as $p)<div class="text-sm border-b py-2 last:border-0 flex items-center justify-between"><div><p>Rp {{ number_format($p->amount,0,',','.') }} · {{ $p->paid_at->format('d M Y') }}</p><a href="{{ asset('storage/'.$p->proof_path) }}" target="_blank" class="text-summit hover:underline">Lihat Bukti</a></div><x-status-badge :status="$p->status" /></div>@endforeach</div>@endif
<a href="{{ route('pengelola.bookings.index') }}" class="inline-block text-sm text-gray-500 hover:underline">← Kembali</a></div>
@endsection
