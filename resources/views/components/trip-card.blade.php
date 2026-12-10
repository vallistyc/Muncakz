@props(['trip'])
<article class="app-card app-card--interactive group flex h-full flex-col overflow-hidden">
    <div class="h-1.5 bg-gradient-to-r from-summit via-orange-400 to-amber-300"></div>
    <div class="flex flex-1 flex-col p-5 sm:p-6">
        <div class="mb-4 flex items-start justify-between gap-3">
            <div class="min-w-0">
                <p class="app-eyebrow mb-2">{{ $trip->mountain->name ?? 'Destinasi' }}</p>
                <h3 class="text-lg font-bold leading-snug tracking-tight text-forest-800 transition group-hover:text-summit">{{ $trip->title }}</h3>
            </div>
            <x-status-badge :status="$trip->status" />
        </div>

        <div class="mb-5 flex flex-wrap gap-x-4 gap-y-2 text-sm text-gray-500">
            <span class="inline-flex items-center gap-2">
                <svg class="h-4 w-4 text-forest-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <rect x="3.5" y="5" width="17" height="16" rx="2" stroke-width="1.7"/>
                    <path d="M7.5 3.5v3M16.5 3.5v3M3.5 9.5h17" stroke-linecap="round" stroke-width="1.7"/>
                </svg>
                {{ $trip->departure_date->format('d M Y') }}
            </span>
            <span class="inline-flex items-center gap-2">
                <svg class="h-4 w-4 text-forest-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M12 21s7-5.2 7-11a7 7 0 1 0-14 0c0 5.8 7 11 7 11Z" stroke-linejoin="round" stroke-width="1.7"/>
                    <circle cx="12" cy="10" r="2.2" stroke-width="1.7"/>
                </svg>
                Sisa {{ $trip->remainingQuota() }} dari {{ $trip->quota }} kursi
            </span>
        </div>

        <div class="mt-auto flex items-end justify-between gap-3 border-t border-gray-100 pt-4">
            <div>
                <p class="mb-1 text-xs font-medium text-gray-500">Harga per orang</p>
                <p class="text-xl font-extrabold tracking-tight text-forest-800">Rp {{ number_format($trip->price,0,',','.') }}</p>
            </div>
            <a href="{{ route('trips.show',$trip) }}" class="inline-flex min-h-11 shrink-0 items-center gap-2 rounded-xl bg-forest-700 px-4 text-sm font-bold text-white transition hover:bg-forest-800">
                Detail
                <svg class="h-4 w-4 transition group-hover:translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="M5 12h14m-6-6 6 6-6 6" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                </svg>
            </a>
        </div>
    </div>
</article>
