@props(['trip'])

<div class="bg-white rounded-2xl shadow hover:shadow-md transition overflow-hidden">
    <div class="p-5">
        <h3 class="font-semibold text-forest-700 text-base mb-1">{{ $trip->title }}</h3>
        <p class="text-sm text-gray-500 mb-2">{{ $trip->mountain->name ?? '-' }}</p>
        <p class="text-sm text-gray-600 mb-1">
            📅 {{ $trip->departure_date->format('d M Y') }}
        </p>
        <p class="text-sm text-gray-600 mb-2">
            💰 Rp {{ number_format($trip->price, 0, ',', '.') }}
        </p>
        <div class="flex items-center justify-between">
            <span class="text-xs text-gray-500">
                Sisa: {{ $trip->remainingQuota() }} / {{ $trip->quota }}
            </span>
            <x-status-badge :status="$trip->status" />
        </div>
    </div>
    <div class="px-5 pb-4">
        <a href="{{ route('trips.show', $trip) }}"
           class="block text-center bg-forest-700 text-white py-2 rounded-lg text-sm font-semibold hover:opacity-90">
            Lihat Detail
        </a>
    </div>
</div>
