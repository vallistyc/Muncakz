<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Gunung <span class="text-red-500">*</span></label>
    <select name="mountain_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-forest-700">
        <option value="">Pilih Gunung</option>
        @foreach($mountains as $m)
        <option value="{{ $m->id }}" @selected(old('mountain_id', $trip->mountain_id ?? '') == $m->id)>{{ $m->name }}</option>
        @endforeach
    </select>
    @error('mountain_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>
<x-form.input name="title" label="Judul Trip" value="{{ old('title', $trip->title ?? '') }}" required />
<div class="grid grid-cols-2 gap-4">
    <x-form.input name="departure_date" label="Tanggal Berangkat" type="date" value="{{ old('departure_date', isset($trip) ? $trip->departure_date->format('Y-m-d') : '') }}" required />
    <x-form.input name="return_date" label="Tanggal Kembali" type="date" value="{{ old('return_date', isset($trip) ? $trip->return_date->format('Y-m-d') : '') }}" required />
</div>
<x-form.input name="meeting_point" label="Titik Kumpul" value="{{ old('meeting_point', $trip->meeting_point ?? '') }}" required />
<div class="grid grid-cols-2 gap-4">
    <x-form.input name="price" label="Harga (Rp)" type="number" value="{{ old('price', $trip->price ?? '') }}" required />
    <x-form.input name="quota" label="Kuota" type="number" value="{{ old('quota', $trip->quota ?? '') }}" required />
</div>
<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Kesulitan</label>
        <select name="difficulty" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            @foreach(['pemula','menengah','sulit'] as $d)
            <option value="{{ $d }}" @selected(old('difficulty', $trip->difficulty ?? '') === $d)>{{ ucfirst($d) }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
        <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
            @foreach(['buka','ditutup','selesai'] as $s)
            <option value="{{ $s }}" @selected(old('status', $trip->status ?? 'buka') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>
    </div>
</div>
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
    <textarea name="description" rows="3"
              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-forest-700">{{ old('description', $trip->description ?? '') }}</textarea>
</div>
