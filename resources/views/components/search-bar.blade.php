@props(['placeholder'=>'Cari...','name'=>'q','value'=>''])
<div class="flex gap-2">
<input type="text" name="{{ $name }}" value="{{ $value }}" placeholder="{{ $placeholder }}" aria-label="{{ $placeholder }}" class="min-w-0 flex-1 border border-gray-300 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-forest-700">
<button type="submit" class="min-h-11 rounded-xl bg-forest-700 px-4 text-sm font-bold text-white transition hover:bg-forest-800">Cari</button></div>
