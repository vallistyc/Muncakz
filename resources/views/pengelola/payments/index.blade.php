@extends('layouts.app')
@section('title','Verifikasi Pembayaran')
@section('content')
<h1 class="text-xl font-bold text-forest-700 mb-4">Pembayaran</h1>
<form method="GET" class="flex gap-2 mb-4"><select name="status" onchange="this.form.submit()" class="border border-gray-300 rounded-lg px-3 py-2 text-sm"><option value="">Antrean (menunggu)</option>@foreach(['menunggu','diterima','ditolak'] as $s)<option value="{{ $s }}" @selected(request('status')===$s)>{{ ucfirst($s) }}</option>@endforeach</select></form>
@if($payments->isEmpty())<x-empty-state message="Tidak ada pembayaran." />
@else<div class="space-y-4">
@foreach($payments as $p)
<div class="bg-white rounded-2xl shadow p-5 text-sm">
<div class="flex justify-between items-start mb-2">
<div><p class="font-semibold">{{ $p->booking->code }} — {{ $p->booking->user->name }}</p><p class="text-gray-500">{{ $p->booking->trip->title }}</p><p>Rp {{ number_format($p->amount,0,',','.') }} · {{ $p->paid_at->format('d M Y H:i') }}</p><a href="{{ $p->proof_path === 'demo/payment-proof.svg' ? asset($p->proof_path) : asset('storage/'.$p->proof_path) }}" target="_blank" rel="noopener" class="text-summit hover:underline">Lihat Bukti</a></div>
<x-status-badge :status="$p->status" />
</div>
@if($p->status==='menunggu')
<form method="POST" action="{{ route('pengelola.payments.update',$p) }}" class="grid grid-cols-2 gap-2 mt-3">@csrf @method('PUT')
<input type="text" name="note" placeholder="Catatan" class="col-span-2 min-w-0 border border-gray-300 rounded-lg px-3 py-2 text-sm">
<button name="decision" value="terima" class="min-h-11 bg-green-600 text-white px-3 rounded-lg text-sm">Terima</button>
<button name="decision" value="tolak" class="min-h-11 bg-red-600 text-white px-3 rounded-lg text-sm">Tolak</button>
</form>@endif
</div>
@endforeach</div>
<div class="mt-4">{{ $payments->links() }}</div>@endif
@endsection
