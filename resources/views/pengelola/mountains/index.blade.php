@extends('layouts.app')
@section('title','Daftar Gunung')
@section('content')
<div class="flex justify-between items-center mb-4"><h1 class="text-xl font-bold text-forest-700">Gunung</h1><a href="{{ route('pengelola.mountains.create') }}" class="bg-forest-700 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-90">+ Tambah</a></div>
<form method="GET" class="flex gap-2 mb-4"><x-search-bar placeholder="Cari nama gunung..." value="{{ request('q') }}" /></form>
@if($mountains->isEmpty())<x-empty-state message="Belum ada gunung terdaftar." />
@else<div class="overflow-x-auto"><table class="w-full text-sm bg-white rounded-xl shadow">
<thead class="bg-forest-50 text-forest-700"><tr><th class="text-left px-4 py-3">Nama</th><th class="text-left px-4 py-3">Provinsi</th><th class="text-right px-4 py-3">mdpl</th><th class="px-4 py-3"></th></tr></thead>
<tbody class="divide-y divide-gray-100">
@foreach($mountains as $m)
<tr class="hover:bg-gray-50">
<td class="px-4 py-3 font-medium">{{ $m->name }}</td><td class="px-4 py-3 text-gray-500">{{ $m->province }}</td><td class="px-4 py-3 text-right">{{ number_format($m->elevation_masl) }}</td>
<td class="px-4 py-3"><div class="flex gap-2 justify-end"><a href="{{ route('pengelola.mountains.show',$m) }}" class="text-forest-700 hover:underline">Detail</a><a href="{{ route('pengelola.mountains.edit',$m) }}" class="text-summit hover:underline">Edit</a><x-delete-button :action="route('pengelola.mountains.destroy',$m)" /></div></td>
</tr>
@endforeach
</tbody></table></div>
<div class="mt-4">{{ $mountains->links() }}</div>
@endif
@endsection
