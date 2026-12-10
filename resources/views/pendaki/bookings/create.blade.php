@extends('layouts.app')
@section('title', 'Booking Trip')
@section('content')
<div class="max-w-2xl mx-auto">
    <h1 class="text-xl font-bold text-forest-700 mb-1">Booking: {{ $trip->title }}</h1>
    <p class="text-sm text-gray-500 mb-4">Rp {{ number_format($trip->price, 0, ',', '.') }}/orang</p>

    @if($errors->any())
    <div class="mb-4 rounded-lg bg-red-100 border border-red-300 text-red-800 px-4 py-3 text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('pendaki.bookings.store') }}"
          x-data="{
              rows: {{ Js::from(old('participants', [[]])) }},
              price: {{ $trip->price }},
              blank() { return { name: '', gender: 'L', birth_date: '', phone: '', emergency_contact: '' }; },
              init() { this.rows = this.rows.map(r => ({ ...this.blank(), ...r })); }
          }">
        @csrf
        <input type="hidden" name="trip_id" value="{{ $trip->id }}">

        <div class="bg-white rounded-2xl shadow p-6 space-y-4 mb-4">
            <x-form.input name="contact_phone" label="Nomor Kontak" value="{{ old('contact_phone') }}" required />
        </div>

        <template x-for="(row, i) in rows" :key="i">
            <fieldset class="bg-white rounded-2xl shadow p-5 mb-4 space-y-3">
                <legend class="font-semibold text-forest-700 text-sm" x-text="'Peserta ' + (i + 1)"></legend>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                    <input :name="`participants[${i}][name]`" x-model="row.name" placeholder="Nama lengkap"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    <select :name="`participants[${i}][gender]`" x-model="row.gender"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        <option value="L">Laki-laki</option>
                        <option value="P">Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <input type="date" :name="`participants[${i}][birth_date]`" x-model="row.birth_date"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP</label>
                    <input :name="`participants[${i}][phone]`" x-model="row.phone" placeholder="Nomor HP"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kontak Darurat</label>
                    <input :name="`participants[${i}][emergency_contact]`" x-model="row.emergency_contact"
                           placeholder="Nama & nomor kontak darurat"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                </div>
                <button type="button" x-show="rows.length > 1" @click="rows.splice(i, 1)"
                        class="text-sm text-red-500 hover:underline">Hapus peserta ini</button>
            </fieldset>
        </template>

        <div class="flex gap-3 mb-4">
            <button type="button" :disabled="rows.length >= 10" @click="rows.push(blank())"
                    class="text-sm bg-forest-50 text-forest-700 px-4 py-2 rounded-lg font-medium hover:opacity-90 disabled:opacity-40">
                + Tambah Peserta
            </button>
        </div>

        <div class="bg-white rounded-2xl shadow p-4 mb-4 text-sm">
            <p class="font-medium">Total Pembayaran:</p>
            <p class="text-xl font-bold text-summit">
                Rp <span x-text="(rows.length * price).toLocaleString('id-ID')"></span>
            </p>
        </div>

        <button type="submit" class="w-full bg-summit text-white py-3 rounded-xl font-bold hover:opacity-90">
            Booking Sekarang
        </button>
    </form>
</div>
@endsection
