@extends('layouts.app')
@section('title','Booking Trip')
@section('content')
<div class="max-w-2xl mx-auto">
<div class="mb-6">
    <p class="app-eyebrow mb-1">Satu langkah menuju perjalananmu</p>
    <h1 class="app-page-title">Booking Trip</h1>
    <p class="mt-2 font-semibold text-forest-800">{{ $trip->title }}</p>
    <p class="mt-1 text-sm text-gray-500">{{ $trip->mountain->name }} · {{ $trip->departure_date->format('d M Y') }} · Rp {{ number_format($trip->price,0,',','.') }}/orang</p>
</div>
@if($errors->any())<div class="mb-4 rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800"><ul class="list-inside list-disc">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
<form method="POST" action="{{ route('pendaki.bookings.store') }}"
  x-data="{ rows:{{ Js::from(old('participants',[[]])) }}, price:{{ $trip->price }}, blank(){ return{name:'',gender:'L',birth_date:'',phone:'',emergency_contact:''}; }, init(){ this.rows=this.rows.map(r=>({...this.blank(),...r})); } }">
@csrf
<input type="hidden" name="trip_id" value="{{ $trip->id }}">
<div class="app-card mb-4 space-y-4 p-5 sm:p-6"><div><p class="app-eyebrow mb-1">Kontak pemesan</p><p class="text-sm text-gray-500">Kami gunakan untuk menghubungimu terkait trip.</p></div><x-form.input name="contact_phone" label="Nomor Kontak" type="tel" value="{{ old('contact_phone') }}" required /></div>
<template x-for="(row,i) in rows" :key="i">
<fieldset class="app-card mb-4 space-y-4 p-5 sm:p-6">
<legend class="px-1 text-base font-bold text-forest-800" x-text="'Peserta '+(i+1)"></legend>
<div><label class="block text-sm font-medium text-gray-700 mb-1">Nama</label><input :name="`participants[${i}][name]`" x-model="row.name" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></div>
<div><label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label><select :name="`participants[${i}][gender]`" x-model="row.gender" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"><option value="L">Laki-laki</option><option value="P">Perempuan</option></select></div>
<div><label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label><input type="date" :name="`participants[${i}][birth_date]`" x-model="row.birth_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></div>
<div><label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label><input :name="`participants[${i}][phone]`" x-model="row.phone" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></div>
<div><label class="block text-sm font-medium text-gray-700 mb-1">Kontak Darurat</label><input :name="`participants[${i}][emergency_contact]`" x-model="row.emergency_contact" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm"></div>
<button type="button" x-show="rows.length>1" @click="rows.splice(i,1)" class="min-h-11 rounded-lg px-3 text-sm font-semibold text-red-600 transition hover:bg-red-50">Hapus peserta ini</button>
</fieldset>
</template>
<div class="mb-4"><button type="button" :disabled="rows.length>=10" @click="rows.push(blank())" class="min-h-11 rounded-xl bg-forest-50 px-4 text-sm font-bold text-forest-800 transition hover:bg-forest-100 disabled:opacity-40">+ Tambah Peserta</button></div>
<div class="app-card mb-4 flex items-center justify-between gap-3 p-5">
    <div><p class="text-sm font-semibold text-gray-500">Total biaya</p><p class="mt-1 text-xs text-gray-500" x-text="rows.length+' peserta × Rp '+price.toLocaleString('id-ID')"></p></div>
    <p class="text-right text-xl font-extrabold text-summit">Rp <span x-text="(rows.length*price).toLocaleString('id-ID')"></span></p>
</div>
<button type="submit" class="min-h-12 w-full rounded-xl bg-summit px-5 font-extrabold text-white shadow-lg shadow-summit/15 transition hover:bg-orange-700">Lanjutkan Booking</button>
</form></div>
@endsection
