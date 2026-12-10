@props(['status'])

@php
$warna = match ($status) {
    'buka', 'diterima', 'terkonfirmasi', 'disetujui', 'dikembalikan' => 'bg-green-100 text-green-800',
    'menunggu', 'menunggu_pembayaran', 'menunggu_verifikasi', 'diajukan', 'penuh' => 'bg-amber-100 text-amber-800',
    'ditolak', 'dibatalkan', 'ditutup' => 'bg-red-100 text-red-800',
    default => 'bg-gray-100 text-gray-700',
};
@endphp

<span class="inline-block rounded-full px-3 py-1 text-xs font-semibold {{ $warna }}">
    {{ \Illuminate\Support\Str::headline($status) }}
</span>
