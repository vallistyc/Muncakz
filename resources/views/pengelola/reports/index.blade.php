@extends('layouts.app')
@section('title', 'Laporan')
@section('content')
<h1 class="text-xl font-bold text-forest-700 mb-4">Laporan</h1>

<form method="GET" class="flex gap-2 mb-6">
    <select name="year" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        @for($y = now()->year; $y >= now()->year - 2; $y--)
        <option value="{{ $y }}" @selected($year == $y)>{{ $y }}</option>
        @endfor
    </select>
    <select name="month" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        @for($m = 1; $m <= 12; $m++)
        <option value="{{ $m }}" @selected($month == $m)>{{ \Carbon\Carbon::create()->month($m)->locale('id')->monthName }}</option>
        @endfor
    </select>
</form>

<div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
    <div class="bg-white rounded-2xl shadow p-5 text-center">
        <p class="text-sm text-gray-500">Total Booking</p>
        <p class="text-3xl font-bold text-forest-700">{{ $bookingsCount }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5 text-center">
        <p class="text-sm text-gray-500">Pendapatan</p>
        <p class="text-2xl font-bold text-summit">Rp {{ number_format($revenue, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl shadow p-5 text-center">
        <p class="text-sm text-gray-500">Sewa Alat</p>
        <p class="text-3xl font-bold text-forest-700">{{ $rentalsCount }}</p>
    </div>
</div>

<h2 class="font-semibold text-forest-700 mb-3">Trip Terpopuler</h2>
@if($popularTrips->isEmpty())
    <x-empty-state message="Tidak ada data trip bulan ini." />
@else
<div class="overflow-x-auto">
    <table class="w-full text-sm bg-white rounded-xl shadow">
        <thead class="bg-forest-50 text-forest-700">
            <tr>
                <th class="text-left px-4 py-3">Trip</th>
                <th class="text-right px-4 py-3">Booking Terkonfirmasi</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($popularTrips as $t)
            <tr>
                <td class="px-4 py-3">{{ $t->title }}</td>
                <td class="px-4 py-3 text-right">{{ $t->confirmed_bookings_count }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endif
@endsection
