@extends('layouts.app')
@section('title', 'Manajemen Sewa')
@section('content')
<h1 class="text-xl font-bold text-forest-700 mb-4">Sewa Alat</h1>
<form method="GET" class="flex gap-2 mb-4">
    <select name="status" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        <option value="">Semua Status</option>
        @foreach(['diajukan','disetujui','ditolak','dikembalikan'] as $s)
        <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
</form>
@if($rentals->isEmpty())
    <x-empty-state message="Belum ada sewa." />
@else
<div class="overflow-x-auto">
    <table class="w-full text-sm bg-white rounded-xl shadow">
        <thead class="bg-forest-50 text-forest-700">
            <tr>
                <th class="text-left px-4 py-3">Kode</th>
                <th class="text-left px-4 py-3">Pendaki</th>
                <th class="px-4 py-3">Mulai</th>
                <th class="px-4 py-3">Selesai</th>
                <th class="text-right px-4 py-3">Total</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3"></th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($rentals as $r)
            <tr>
                <td class="px-4 py-3 font-mono">{{ $r->code }}</td>
                <td class="px-4 py-3">{{ $r->user->name }}</td>
                <td class="px-4 py-3 text-center">{{ $r->start_date->format('d M Y') }}</td>
                <td class="px-4 py-3 text-center">{{ $r->end_date->format('d M Y') }}</td>
                <td class="px-4 py-3 text-right">Rp {{ number_format($r->total_price, 0, ',', '.') }}</td>
                <td class="px-4 py-3"><x-status-badge :status="$r->status" /></td>
                <td class="px-4 py-3">
                    <a href="{{ route('pengelola.rentals.show', $r) }}" class="text-summit hover:underline">Detail</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $rentals->links() }}</div>
@endif
@endsection
