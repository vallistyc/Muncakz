@extends('layouts.app')
@section('title','Sewa Alat')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-xl font-bold text-forest-700 mb-4">Sewa Alat</h1>
    @if($errors->any())
        <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3 text-sm">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif
    <form method="POST" action="{{ route('pendaki.rentals.store') }}" class="space-y-4"
        x-data="{
            catalog: {{ Js::from($gears->map(fn ($gear) => ['id' => $gear->id, 'name' => $gear->name, 'category' => $gear->category, 'price' => $gear->price_per_day, 'stock' => $gear->stock])->values()) }},
            selected: {{ Js::from(old('items', [])) }},
            startDate: {{ Js::from(old('start_date', today()->toDateString())) }},
            endDate: {{ Js::from(old('end_date', today()->toDateString())) }},
            init() { this.selected = this.selected.map(item => ({...item, gear_id: Number(item.gear_id), qty: Number(item.qty)})); },
            has(id) { return this.selected.some(item => item.gear_id === id); },
            add(id) { if (!this.has(id)) this.selected.push({gear_id: id, qty: 1}); },
            remove(index) { this.selected.splice(index, 1); },
            gear(id) { return this.catalog.find(item => item.id === id); },
            days() { const start = new Date(this.startDate + 'T00:00:00'); const end = new Date(this.endDate + 'T00:00:00'); return Math.max(1, Math.floor((end - start) / 86400000) + 1); },
            total() { return this.selected.reduce((sum, item) => sum + this.gear(item.gear_id).price * item.qty, 0) * this.days(); }
        }">
        @csrf
        <div class="bg-white rounded-2xl shadow p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <x-form.input name="start_date" label="Tanggal Mulai" type="date" x-model="startDate" required />
            <x-form.input name="end_date" label="Tanggal Selesai" type="date" x-model="endDate" required />
        </div>
        <div class="bg-white rounded-2xl shadow p-6">
            <h2 class="font-semibold text-forest-700 mb-3">Pilih Alat</h2>
            @foreach($gears->groupBy('category') as $category => $items)
                <h3 class="text-xs font-bold text-gray-400 uppercase tracking-wider mt-4 mb-2">{{ $category }}</h3>
                <div class="space-y-2">
                    @foreach($items as $gear)
                        <div class="flex items-center gap-3 text-sm border-b last:border-0 py-2">
                            <span class="flex-1">{{ $gear->name }} · Rp {{ number_format($gear->price_per_day,0,',','.') }}/hari · Stok {{ $gear->stock }}</span>
                            <button type="button" @click="add({{ $gear->id }})" :disabled="has({{ $gear->id }})"
                                class="min-h-11 px-4 rounded-lg bg-forest-50 text-forest-700 font-medium disabled:opacity-40">Tambah</button>
                        </div>
                    @endforeach
                </div>
            @endforeach
            <template x-for="(item,index) in selected" :key="item.gear_id">
                <div class="mt-4 flex items-center gap-3 rounded-lg bg-forest-50 p-3 text-sm">
                    <input type="hidden" :name="`items[${index}][gear_id]`" :value="item.gear_id">
                    <span class="flex-1" x-text="gear(item.gear_id).name"></span>
                    <input type="number" :name="`items[${index}][qty]`" x-model.number="item.qty" min="1"
                        :max="gear(item.gear_id).stock" class="w-20 min-h-11 border border-gray-300 rounded-lg px-2 text-center" required>
                    <button type="button" @click="remove(index)" class="min-h-11 px-3 text-red-600">Hapus</button>
                </div>
            </template>
            @error('items')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror
        </div>
        <div class="bg-white rounded-2xl shadow p-5 text-sm">
            <p>Estimasi durasi <span x-text="days()"></span> hari. Harga akhir dihitung server.</p>
            <p class="text-xl font-bold text-summit">Perkiraan: Rp <span x-text="total().toLocaleString('id-ID')"></span></p>
        </div>
        <button type="submit" class="w-full min-h-12 bg-forest-700 text-white rounded-xl font-bold hover:opacity-90">Ajukan Sewa</button>
    </form>
</div>
@endsection
