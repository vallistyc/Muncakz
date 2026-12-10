@extends('layouts.app')
@section('title','Alat Pendakian')
@section('content')
<div class="flex justify-between items-center mb-4"><h1 class="text-xl font-bold text-forest-700">Alat Pendakian</h1><a href="{{ route('pengelola.gears.create') }}" class="bg-forest-700 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-90">+ Tambah</a></div>
<form method="GET" class="flex flex-wrap gap-2 mb-4"><x-search-bar placeholder="Cari nama alat..." value="{{ request('q') }}" />
<select name="category" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm"><option value="">Semua Kategori</option>@foreach($categories as $cat)<option value="{{ $cat }}" @selected(request('category')===$cat)>{{ $cat }}</option>@endforeach</select></form>
@if($gears->isEmpty())<x-empty-state message="Belum ada alat terdaftar." />
@else<div class="overflow-x-auto"><table class="w-full text-sm bg-white rounded-xl shadow">
<thead class="bg-forest-50 text-forest-700"><tr><th class="text-left px-4 py-3">Nama</th><th class="text-left px-4 py-3">Kategori</th><th class="text-right px-4 py-3">Harga/hari</th><th class="text-right px-4 py-3">Stok</th><th></th></tr></thead>
<tbody class="divide-y divide-gray-100">
@foreach($gears as $g)<tr class="hover:bg-gray-50"><td class="px-4 py-3 font-medium">{{ $g->name }}</td><td class="px-4 py-3 text-gray-500">{{ $g->category }}</td><td class="px-4 py-3 text-right">Rp {{ number_format($g->price_per_day,0,',','.') }}</td><td class="px-4 py-3 text-right">{{ $g->stock }}</td>
<td class="px-4 py-3"><div class="flex gap-2 justify-end"><a href="{{ route('pengelola.gears.edit',$g) }}" class="text-summit hover:underline">Edit</a><x-delete-button :action="route('pengelola.gears.destroy',$g)" /></div></td></tr>@endforeach
</tbody></table></div><div class="mt-4">{{ $gears->links() }}</div>@endif
@endsection
