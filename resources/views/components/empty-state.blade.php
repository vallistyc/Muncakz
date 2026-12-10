@props(['message' => 'Tidak ada data.'])

<div class="text-center py-16 text-gray-400">
    <svg class="mx-auto w-12 h-12 mb-3 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M9 17v-2a4 4 0 014-4h0a4 4 0 014 4v2M3 20h18M12 3a4 4 0 100 8 4 4 0 000-8z"/>
    </svg>
    <p class="text-sm">{{ $message }}</p>
</div>
