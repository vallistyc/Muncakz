@extends('layouts.app')
@section('title', $trip->title)
@section('content')
<div class="mb-4">
    <h1 class="text-xl font-bold text-forest-700">{{ $trip->title }}</h1>
    <p class="text-sm text-gray-500">{{ $trip->mountain->name }} · {{ $trip->departure_date->format('d M Y') }}</p>
</div>
<div class="grid grid-cols-2 gap-4 text-sm mb-6">
    <div class="bg-white rounded-xl shadow p-4 space-y-1">
        <p><span class="font-medium">Harga:</span> Rp {{ number_format($trip->price, 0, ',', '.') }}</p>
        <p><span class="font-medium">Kuota:</span> {{ $trip->booked_count }}/{{ $trip->quota }}</p>
        <p><span class="font-medium">Status:</span> <x-status-badge :status="$trip->status" /></p>
        <p><span class="font-medium">Kesulitan:</span> {{ ucfirst($trip->difficulty) }}</p>
    </div>
</div>
<h2 class="text-lg font-semibold text-forest-700 mb-3">Booking</h2>
@if($trip->bookings->isEmpty())
    <x-empty-state message="Belum ada booking untuk trip ini." />
@else
    <div class="overflow-x-auto">
        <table class="w-full text-sm bg-white rounded-xl shadow">
            <thead class="bg-forest-50"><tr>
                <th class="text-left px-4 py-2">Kode</th>
                <th class="text-left px-4 py-2">Pendaki</th>
                <th class="px-4 py-2">Status</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($trip->bookings as $b)
                <tr>
                    <td class="px-4 py-2">{{ $b->code }}</td>
                    <td class="px-4 py-2">{{ $b->user->name }}</td>
                    <td class="px-4 py-2"><x-status-badge :status="$b->status" /></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif
@endsection
