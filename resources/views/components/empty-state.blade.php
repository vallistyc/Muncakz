@props(['message'=>'Tidak ada data.'])
<div class="rounded-2xl border border-dashed border-forest-100 bg-white/70 px-6 py-12 text-center">
    <span class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-2xl bg-forest-50 text-forest-700">
        <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path d="m3 19 6-10 3.2 5 2-3L21 19H3Z" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"/>
        </svg>
    </span>
    <p class="text-sm font-medium text-gray-600">{{ $message }}</p>
</div>
