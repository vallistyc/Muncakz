@extends('layouts.app')
@section('title','Laporan')
@section('content')
<div class="mb-6">
    <p class="app-eyebrow mb-1">Pantau performa</p>
    <h1 class="app-page-title">Laporan</h1>
    <p class="mt-2 text-sm text-gray-500 sm:text-base">Ringkasan pendapatan, okupansi, dan penyewaan alat.</p>
</div>
<form method="GET" class="app-card mb-7 grid grid-cols-1 gap-3 p-4 sm:grid-cols-3 sm:p-5">
    <x-form.input name="from" label="Dari tanggal" type="date" value="{{ request('from', $from->toDateString()) }}" />
    <x-form.input name="to" label="Sampai tanggal" type="date" value="{{ request('to', $to->toDateString()) }}" />
    <button type="submit" class="min-h-11 self-end rounded-xl bg-forest-700 px-4 font-bold text-white transition hover:bg-forest-800">Terapkan Filter</button>
</form>
@if($errors->any())
    <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3 text-sm">
        @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
    </div>
@endif

<section class="mb-8">
    <h2 class="app-section-title mb-3">Pendapatan per Gunung</h2>
    @if($pendapatan->isEmpty())
        <x-empty-state message="Belum ada pembayaran diterima pada rentang tanggal ini." />
    @else
        <div class="overflow-x-auto">
            <table class="app-table overflow-hidden rounded-2xl text-sm shadow-sm">
                <thead class="bg-forest-50 text-forest-700"><tr><th class="text-left px-4 py-3">Gunung</th><th class="text-right px-4 py-3">Jumlah Booking</th><th class="text-right px-4 py-3">Pendapatan</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($pendapatan as $row)
                        <tr><td class="px-4 py-3">{{ $row->gunung }}</td><td class="px-4 py-3 text-right">{{ $row->jumlah_booking }}</td><td class="px-4 py-3 text-right">Rp {{ number_format($row->total_pendapatan,0,',','.') }}</td></tr>
                    @endforeach
                    <tr class="font-bold bg-forest-50"><td class="px-4 py-3" colspan="2">Total</td><td class="px-4 py-3 text-right">Rp {{ number_format($pendapatan->sum('total_pendapatan'),0,',','.') }}</td></tr>
                </tbody>
            </table>
        </div>
    @endif
</section>

<section class="mb-8">
    <h2 class="app-section-title mb-3">Okupansi Trip</h2>
    @if($okupansi->isEmpty())
        <x-empty-state message="Tidak ada trip pada rentang tanggal ini." />
    @else
        <div class="overflow-x-auto">
            <table class="app-table overflow-hidden rounded-2xl text-sm shadow-sm">
                <thead class="bg-forest-50 text-forest-700"><tr><th class="text-left px-4 py-3">Trip</th><th class="text-left px-4 py-3">Gunung</th><th class="px-4 py-3">Berangkat</th><th class="text-right px-4 py-3">Peserta / Kuota</th><th class="text-right px-4 py-3">Terisi</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($okupansi as $row)
                        <tr><td class="px-4 py-3">{{ $row->title }}</td><td class="px-4 py-3">{{ $row->gunung }}</td><td class="px-4 py-3 text-center">{{ \Illuminate\Support\Carbon::parse($row->departure_date)->format('d M Y') }}</td><td class="px-4 py-3 text-right">{{ $row->peserta_terkonfirmasi }} / {{ $row->quota }}</td><td class="px-4 py-3 text-right">{{ number_format($row->persen_terisi,1,',','.') }}%</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

<section>
    <h2 class="app-section-title mb-3">Alat Paling Sering Disewa</h2>
    @if($alat->isEmpty())
        <x-empty-state message="Belum ada alat yang disetujui atau dikembalikan pada rentang tanggal ini." />
    @else
        <div class="overflow-x-auto">
            <table class="app-table overflow-hidden rounded-2xl text-sm shadow-sm">
                <thead class="bg-forest-50 text-forest-700"><tr><th class="text-left px-4 py-3">Alat</th><th class="text-right px-4 py-3">Total Unit</th><th class="text-right px-4 py-3">Pendapatan</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($alat as $row)
                        <tr><td class="px-4 py-3">{{ $row->name }}</td><td class="px-4 py-3 text-right">{{ $row->total_unit }}</td><td class="px-4 py-3 text-right">Rp {{ number_format($row->total_pendapatan,0,',','.') }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>
@endsection
