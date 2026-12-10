@extends('layouts.app')
@section('title', 'Detail Pembatalan')
@section('content')
<div class="max-w-lg mx-auto">
    <div class="bg-white rounded-2xl shadow p-6 space-y-2 text-sm">
        <div class="flex justify-between items-center mb-3">
            <h1 class="text-xl font-bold text-forest-700">Pembatalan</h1>
            <x-status-badge :status="$cancellation->status" />
        </div>
        <p><span class="font-medium">Booking:</span> {{ $cancellation->booking->code }}</p>
        <p><span class="font-medium">Pendaki:</span> {{ $cancellation->requester->name }}</p>
        <p><span class="font-medium">Trip:</span> {{ $cancellation->booking->trip->title }}</p>
        <p><span class="font-medium">Alasan:</span> {{ $cancellation->reason }}</p>
        <p><span class="font-medium">H- sebelum keberangkatan:</span> {{ $cancellation->days_before }}</p>
        <p><span class="font-medium">Refund:</span> {{ $cancellation->refund_percent }}% = Rp {{ number_format($cancellation->refund_amount, 0, ',', '.') }}</p>
    </div>
    <a href="{{ route('pengelola.cancellations.index') }}" class="mt-4 inline-block text-sm text-gray-500 hover:underline">← Kembali</a>
</div>
@endsection
