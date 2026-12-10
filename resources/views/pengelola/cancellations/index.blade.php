@extends('layouts.app')
@section('title', 'Pembatalan')
@section('content')
<h1 class="text-xl font-bold text-forest-700 mb-4">Pembatalan Booking</h1>
@if($cancellations->isEmpty())
    <x-empty-state message="Tidak ada pengajuan pembatalan." />
@else
<div class="space-y-4">
    @foreach($cancellations as $c)
    <div class="bg-white rounded-2xl shadow p-5 text-sm">
        <div class="flex justify-between mb-2">
            <div>
                <p class="font-semibold">{{ $c->booking->code }} — {{ $c->requester->name }}</p>
                <p class="text-gray-500">{{ $c->booking->trip->title }}</p>
                <p>Refund: {{ $c->refund_percent }}% (Rp {{ number_format($c->refund_amount, 0, ',', '.') }})</p>
                <p class="text-gray-600 mt-1">{{ $c->reason }}</p>
            </div>
            <x-status-badge :status="$c->status" />
        </div>
        @if($c->status === 'diajukan')
        <form method="POST" action="{{ route('pengelola.cancellations.update', $c) }}" class="flex gap-2 mt-3">
            @csrf @method('PUT')
            <input type="text" name="note" placeholder="Catatan" class="flex-1 border border-gray-300 rounded-lg px-3 py-1.5 text-sm">
            <button name="action" value="setujui" class="bg-green-600 text-white px-4 py-1.5 rounded-lg text-sm">Setujui</button>
            <button name="action" value="tolak" class="bg-red-600 text-white px-4 py-1.5 rounded-lg text-sm">Tolak</button>
        </form>
        @endif
    </div>
    @endforeach
</div>
<div class="mt-4">{{ $cancellations->links() }}</div>
@endif
@endsection
