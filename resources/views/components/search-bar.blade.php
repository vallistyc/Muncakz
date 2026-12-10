@props(['placeholder' => 'Cari...', 'name' => 'q', 'value' => ''])

<div class="flex gap-2">
    <input
        type="text"
        name="{{ $name }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-forest-700"
    >
    <button type="submit"
            class="bg-forest-700 text-white px-4 py-2 rounded-lg text-sm font-semibold hover:opacity-90">
        Cari
    </button>
</div>
