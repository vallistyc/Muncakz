@extends('layouts.app')
@section('title', 'Booking')
@section('content')
<h1 class="text-xl font-bold text-forest-700 mb-4">Semua Booking</h1>
<form method="GET" class="flex flex-wrap gap-2 mb-4">
    <select name="status" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        <option value="">Semua Status</option>
        @foreach(['menunggu_pembayaran','menunggu_verifikasi','terkonfirmasi','dibatalkan'] as $s)
        <option value="{{ $s }}" @selected(request('status') === $s)>{{ \Illuminate\Support\Str::headline($s) }}</option>
        @endforeach
    </select>
</form>
@if($bookings->isEmpty())
    <x-empty-state message="Belum ada booking." />
@else
<div class="overflow-x-auto">
    <table class="w-full text-sm bg-white rounded-xl shadow">
        <thead class="bg-forest-50 text-forest-700">
            <tr>
                <th class="text-left px-4 py-3">Kode</th>
                <th class="text-left px-4 py-3">Pendaki</th>
                <th class="text-left px-4 py-3">Trip</th>
                <th class="text-right px-4 py-3">Total</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($bookings as $b)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $b->code }}</td>
                <td class="px-4 py-3">{{ $b->user->name }}</td>
                <td class="px-4 py-3">{{ $b->trip->title }}</td>
                <td class="px-4 py-3 text-right">Rp {{ number_format($b->total_price, 0, ',', '.') }}</td>
                <td class="px-4 py-3"><x-status-badge :status="$b->status" /></td>
                <td class="px-4 py-3">
                    <a href="{{ route('pengelola.bookings.show', $b) }}" class="text-summit hover:underline">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $bookings->links() }}</div>
@endif
@endsection
