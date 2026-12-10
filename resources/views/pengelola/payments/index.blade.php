@extends('layouts.app')
@section('title', 'Verifikasi Pembayaran')
@section('content')
<h1 class="text-xl font-bold text-forest-700 mb-4">Pembayaran</h1>
<form method="GET" class="flex gap-2 mb-4">
    <select name="status" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        <option value="">Antrean (menunggu)</option>
        @foreach(['menunggu','diterima','ditolak'] as $s)
        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
</form>
@if($payments->isEmpty())
    <x-empty-state message="Tidak ada pembayaran." />
@else
<div class="space-y-4">
    @foreach($payments as $payment)
    <div class="bg-white rounded-2xl shadow p-5 text-sm">
        <div class="flex justify-between items-start mb-2">
            <div>
                <p class="font-semibold">{{ $payment->booking->code }} — {{ $payment->booking->user->name }}</p>
                <p class="text-gray-500">{{ $payment->booking->trip->title }}</p>
                <p>Rp {{ number_format($payment->amount, 0, ',', '.') }} · {{ $payment->paid_at->format('d M Y H:i') }}</p>
                <a href="{{ asset('storage/' . $payment->proof_path) }}" target="_blank"
                   class="text-summit hover:underline">Lihat Bukti</a>
                @if($payment->note)<p class="text-gray-500 mt-1">{{ $payment->note }}</p>@endif
            </div>
            <x-status-badge :status="$payment->status" />
        </div>
        @if($payment->status === 'menunggu')
        <form method="POST" action="{{ route('pengelola.payments.update', $payment) }}" class="flex gap-2 mt-3">
            @csrf @method('PUT')
            <input type="text" name="note" placeholder="Catatan (opsional)"
                   class="flex-1 border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
            <button name="action" value="terima"
                    class="bg-green-600 text-white px-4 py-1.5 rounded-lg text-sm hover:opacity-90">Terima</button>
            <button name="action" value="tolak"
                    class="bg-red-600 text-white px-4 py-1.5 rounded-lg text-sm hover:opacity-90">Tolak</button>
        </form>
        @endif
    </div>
    @endforeach
</div>
<div class="mt-4">{{ $payments->links() }}</div>
@endif
@endsection
