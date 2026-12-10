@extends('layouts.app')
@section('title','Daftar Trip')
@section('content')
<div class="flex justify-between items-center mb-4"><h1 class="text-xl font-bold text-forest-700">Trip</h1><a href="{{ route('pengelola.trips.create') }}" class="bg-forest-700 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-90">+ Tambah</a></div>
<form method="GET" class="flex flex-wrap gap-2 mb-4">
<x-search-bar placeholder="Cari trip..." value="{{ request('q') }}" />
<select name="mountain_id" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm"><option value="">Semua Gunung</option>@foreach($mountains as $m)<option value="{{ $m->id }}" @selected(request('mountain_id')==$m->id)>{{ $m->name }}</option>@endforeach</select>
<select name="status" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm"><option value="">Semua Status</option>@foreach(['buka','penuh','ditutup','selesai'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select>
</form>
@if($trips->isEmpty())<x-empty-state message="Belum ada trip." />
@else<div class="overflow-x-auto"><table class="w-full text-sm bg-white rounded-xl shadow">
<thead class="bg-forest-50 text-forest-700"><tr><th class="text-left px-4 py-3">Judul</th><th class="text-left px-4 py-3">Gunung</th><th class="px-4 py-3">Berangkat</th><th class="text-right px-4 py-3">Harga</th><th class="text-center px-4 py-3">Peserta</th><th class="px-4 py-3">Status</th><th></th></tr></thead>
<tbody class="divide-y divide-gray-100">
@foreach($trips as $t)
<tr class="hover:bg-gray-50"><td class="px-4 py-3 font-medium">{{ $t->title }}</td><td class="px-4 py-3 text-gray-500">{{ $t->mountain->name }}</td><td class="px-4 py-3 text-center">{{ $t->departure_date->format('d M Y') }}</td><td class="px-4 py-3 text-right">Rp {{ number_format($t->price,0,',','.') }}</td><td class="px-4 py-3 text-center">{{ $t->booked_count }}/{{ $t->quota }}</td><td class="px-4 py-3"><x-status-badge :status="$t->status" /></td>
<td class="px-4 py-3"><div class="flex gap-2 justify-end"><a href="{{ route('pengelola.trips.edit',$t) }}" class="text-summit hover:underline">Edit</a><x-delete-button :action="route('pengelola.trips.destroy',$t)" /></div></td></tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $trips->links() }}</div>@endif
@endsection
