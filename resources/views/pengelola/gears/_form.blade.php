<x-form.input name="name" label="Nama Alat" value="{{ old('name', $gear->name ?? '') }}" required />
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Kategori</label>
    <input name="category" value="{{ old('category', $gear->category ?? '') }}"
           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-forest-700"
           list="category-list">
    <datalist id="category-list">
        @foreach(['Tenda','Tas','Tidur','Masak','Aksesoris','Pakaian'] as $c)
        <option value="{{ $c }}">
        @endforeach
    </datalist>
    @error('category') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
</div>
<x-form.input name="price_per_day" label="Harga per Hari (Rp)" type="number" value="{{ old('price_per_day', $gear->price_per_day ?? '') }}" required />
<x-form.input name="stock" label="Stok" type="number" value="{{ old('stock', $gear->stock ?? '') }}" required />
<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
    <textarea name="description" rows="2"
              class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-forest-700">{{ old('description', $gear->description ?? '') }}</textarea>
</div>
