@extends('layouts.app')
@section('title', 'Alat Pendakian')
@section('content')
<h1 class="text-2xl font-bold text-forest-700 mb-4">Sewa Alat</h1>
<form method="GET" class="flex flex-wrap gap-2 mb-6">
    <x-search-bar placeholder="Cari alat..." value="{{ request('q') }}" />
    <select name="category" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
        <option value="">Semua Kategori</option>
        @foreach($categories as $cat)
        <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
        @endforeach
    </select>
</form>
@if($gears->isEmpty())
    <x-empty-state message="Tidak ada alat yang tersedia." />
@else
<div class="overflow-x-auto">
    <table class="w-full text-sm bg-white rounded-xl shadow">
        <thead class="bg-forest-50 text-forest-700">
            <tr>
                <th class="text-left px-4 py-3">Nama</th>
                <th class="text-left px-4 py-3">Kategori</th>
                <th class="text-right px-4 py-3">Harga/hari</th>
                <th class="text-right px-4 py-3">Stok</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @foreach($gears as $gear)
            <tr>
                <td class="px-4 py-3 font-medium">{{ $gear->name }}</td>
                <td class="px-4 py-3 text-gray-500">{{ $gear->category }}</td>
                <td class="px-4 py-3 text-right">Rp {{ number_format($gear->price_per_day, 0, ',', '.') }}</td>
                <td class="px-4 py-3 text-right">{{ $gear->stock }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $gears->links() }}</div>
@endif
@endsection
