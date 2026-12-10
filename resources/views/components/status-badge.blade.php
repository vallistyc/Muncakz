@props(['status'])
@php
$warna = match ($status) {
    'buka', 'diterima', 'terkonfirmasi', 'disetujui', 'dikembalikan' => 'bg-green-50 text-green-800 ring-green-700/10',
    'menunggu', 'menunggu_pembayaran', 'menunggu_verifikasi', 'diajukan', 'penuh' => 'bg-amber-50 text-amber-800 ring-amber-700/10',
    'ditolak', 'dibatalkan', 'ditutup' => 'bg-red-50 text-red-800 ring-red-700/10',
    default => 'bg-gray-50 text-gray-700 ring-gray-500/10',
};
@endphp
<span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1.5 text-xs font-bold ring-1 ring-inset {{ $warna }}">
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ \Illuminate\Support\Str::headline($status) }}
</span>
