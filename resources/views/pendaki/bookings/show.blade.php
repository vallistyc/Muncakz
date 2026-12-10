@extends('layouts.app')
@section('title', 'Detail Booking')
@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-white rounded-2xl shadow p-6">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-bold text-forest-700">{{ $booking->code }}</h1>
            <x-status-badge :status="$booking->status" />
        </div>
        <div class="text-sm space-y-1">
            <p><span class="font-medium">Trip:</span> {{ $booking->trip->title }}</p>
            <p><span class="font-medium">Gunung:</span> {{ $booking->trip->mountain->name }}</p>
            <p><span class="font-medium">Berangkat:</span> {{ $booking->trip->departure_date->format('d M Y') }}</p>
            <p><span class="font-medium">Total:</span> Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
        </div>
    </div>

    {{-- Peserta --}}
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="font-semibold text-forest-700 mb-3">Peserta</h2>
        @foreach($booking->participants as $p)
        <div class="text-sm border-b py-2 last:border-0">
            <p class="font-medium">{{ $p->name }} ({{ $p->gender === 'L' ? 'L' : 'P' }})</p>
            <p class="text-gray-500">{{ $p->phone }} · Darurat: {{ $p->emergency_contact }}</p>
        </div>
        @endforeach
    </div>

    {{-- Upload pembayaran --}}
    @if($booking->status === 'menunggu_pembayaran')
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="font-semibold text-forest-700 mb-3">Upload Bukti Pembayaran</h2>
        <form method="POST" action="{{ route('pendaki.bookings.payments.store', $booking) }}"
              enctype="multipart/form-data" class="space-y-3">
            @csrf
            <x-form.input name="amount" label="Nominal (Rp)" type="number" value="{{ $booking->total_price }}" required />
            <x-form.input name="paid_at" label="Tanggal Bayar" type="datetime-local" required />
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Bukti Transfer (JPG/PNG/PDF, maks 2MB)</label>
                <input type="file" name="proof" accept=".jpg,.jpeg,.png,.pdf"
                       class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                @error('proof') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="bg-forest-700 text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90">
                Kirim Bukti
            </button>
        </form>
    </div>
    @endif

    {{-- Riwayat pembayaran --}}
    @if($booking->payments->count())
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="font-semibold text-forest-700 mb-3">Riwayat Pembayaran</h2>
        @foreach($booking->payments as $payment)
        <div class="text-sm border-b py-2 last:border-0 flex items-center justify-between">
            <div>
                <p>Rp {{ number_format($payment->amount, 0, ',', '.') }} · {{ $payment->paid_at->format('d M Y H:i') }}</p>
                @if($payment->note) <p class="text-gray-500">{{ $payment->note }}</p> @endif
            </div>
            <x-status-badge :status="$payment->status" />
        </div>
        @endforeach
    </div>
    @endif

    {{-- Pembatalan --}}
    @if(in_array($booking->status, ['menunggu_pembayaran', 'menunggu_verifikasi', 'terkonfirmasi']) && !$booking->cancellation)
    <div class="bg-white rounded-2xl shadow p-6">
        <h2 class="font-semibold text-red-600 mb-3">Batalkan Booking</h2>
        <form method="POST" action="{{ route('pendaki.bookings.cancellations.store', $booking) }}"
              onsubmit="return confirm('Yakin ingin membatalkan booking ini?')" class="space-y-3">
            @csrf
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Pembatalan</label>
                <textarea name="reason" rows="3" required
                          class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></textarea>
            </div>
            <button type="submit" class="bg-red-600 text-white px-5 py-2 rounded-lg font-semibold hover:opacity-90">
                Ajukan Pembatalan
            </button>
        </form>
    </div>
    @endif
</div>
@endsection
