<x-form.input name="name" label="Nama Gunung" value="{{ old('name', $mountain->name ?? '') }}" required />
<x-form.input name="province" label="Provinsi" value="{{ old('province', $mountain->province ?? '') }}" required />
<x-form.input name="regency" label="Kabupaten/Kota" value="{{ old('regency', $mountain->regency ?? '') }}" />
<x-form.input name="elevation_masl" label="Ketinggian (mdpl)" type="number" value="{{ old('elevation_masl', $mountain->elevation_masl ?? '') }}" required />
<x-form.input name="basecamp" label="Basecamp" value="{{ old('basecamp', $mountain->basecamp ?? '') }}" />
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
    <textarea name="description" rows="3"
              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-forest-700">{{ old('description', $mountain->description ?? '') }}</textarea>
    @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>
